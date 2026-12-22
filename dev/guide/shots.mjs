// shots.mjs — captures d'écran du guide (compétitions FICTIVES seulement), Chrome headless, échelle 2, mode clair.
//
//   node dev/guide/shots.mjs <CODE=ToId> [CODE=ToId …] [--only=nom]
//
// Les vues sont décrites dans shots.list.mjs : page, préparation (JavaScript exécuté dans la page), zone à capturer
// (du haut de « from » au bas de « to »). Les codes sont ceux des compétitions de démonstration. Sortie : docs/img/.
import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import list from './shots.list.mjs';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const OUT = path.resolve(HERE, '..', '..', 'docs', 'img');
const BASE = process.env.IANSEO_URL || 'http://localhost:8080/ianseo/';   // serveur de développement
const CHROME = 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const args = process.argv.slice(2);
const only = (args.find((a) => a.startsWith('--only=')) || '').slice(7);
const ids = Object.fromEntries(args.filter((a) => /^\w+=\d+$/.test(a)).map((a) => a.split('=')));
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const port = 9400 + Math.floor(Math.random() * 400);
const profile = fs.mkdtempSync(path.join(os.tmpdir(), 'guide-'));
const chrome = spawn(CHROME, ['--headless=new', '--disable-gpu', '--hide-scrollbars', '--no-first-run',
  `--remote-debugging-port=${port}`, `--user-data-dir=${profile}`, 'about:blank'], { stdio: 'ignore' });
// Aides disponibles dans « pre », « from » et « to ».
const HELP = `window.confirm = () => true;
  var $$ = (s) => [...document.querySelectorAll(s)], wait = (ms) => new Promise((r) => setTimeout(r, ms));
  var card = (t) => $$('#Content .card, #Content .eq-card, #Content details').find((e) => e.offsetParent && (e.querySelector('h3, summary') || e).textContent.includes(t));
  var click = (s) => (typeof s === 'string' ? document.querySelector(s) : s).click();`;
let failed = 0;
try {
  let v;
  for (let i = 0; i < 60 && !v; i++) { try { v = await (await fetch(`http://127.0.0.1:${port}/json/version`)).json(); } catch { await sleep(200); } }
  const ws = new WebSocket(v.webSocketDebuggerUrl);
  await new Promise((r) => { ws.onopen = r; });
  let id = 0;
  const pending = new Map(), loads = new Map();
  ws.onmessage = (e) => {
    const m = JSON.parse(e.data);
    if (m.id) { pending.get(m.id)?.(m); pending.delete(m.id); } else if (m.method === 'Page.loadEventFired') loads.get(m.sessionId)?.();
  };
  const send = (method, params = {}, sessionId) => new Promise((r) => { const n = ++id; pending.set(n, r); ws.send(JSON.stringify({ id: n, method, params, sessionId })); });
  // Une session par compétition, en parallèle.
  const byTour = Map.groupBy(list, (s) => s.tour);
  await Promise.all([...byTour].map(async ([tour, shots]) => {
    if (!ids[tour]) { console.log(`(${tour} : ToId non donné, vues ignorées)`); return; }
    const { result: { browserContextId } } = await send('Target.createBrowserContext');
    const { result: { targetId } } = await send('Target.createTarget', { url: 'about:blank', browserContextId });
    const { result: { sessionId: s } } = await send('Target.attachToTarget', { targetId, flatten: true });
    await send('Page.enable', {}, s); await send('Network.enable', {}, s);
    await send('Network.setCookie', { name: 'UseLanguage', value: 'fr', domain: 'localhost', path: '/' }, s);
    await send('Emulation.setEmulatedMedia', { features: [{ name: 'prefers-color-scheme', value: 'light' }] }, s);
    const go = async (u) => { const p = new Promise((r) => loads.set(s, r)); await send('Page.navigate', { url: BASE + u }, s); await Promise.race([p, sleep(15000)]); };
    const ev = async (x) => { const r = (await send('Runtime.evaluate', { expression: x, returnByValue: true, awaitPromise: true }, s)).result;
      if (r.exceptionDetails) throw new Error(r.exceptionDetails.exception?.description?.split('\n')[0] || 'erreur'); return r.result.value; };
    await go('Common/TourOn.php?ToId=' + ids[tour]);
    for (const x of shots) {
      if (only && x.file !== only && !x.keep) continue;
      try {
        await send('Emulation.setDeviceMetricsOverride', { width: x.width || 1180, height: x.height || 2600, deviceScaleFactor: 2, mobile: false }, s);
        if (x.url) { await go('Modules/Custom/' + x.url); await sleep(x.sleep || 900); }
        await ev(`(async () => { ${x.url ? HELP.replaceAll('var ', 'window.').replace(', wait =', ', window.wait =') : ''} ${x.pre || ''} })()`);
        await sleep(x.pre ? 700 : 100);
        if (x.hover) { const p = JSON.parse(await ev(`JSON.stringify((() => { const r = (${x.hover}).getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2 }; })())`));
          await send('Input.dispatchMouseEvent', { type: 'mouseMoved', ...p }, s); await sleep(700); if (x.after) await ev(x.after); }
        if (!x.file) continue;
        const box = await ev(`(() => { const a = (${x.from}), b = (${x.to || x.from}), c = (${x.box || x.from}); if (!a || !b || !c) return null;
          const ra = a.getBoundingClientRect(), rb = b.getBoundingClientRect(), rc = c.getBoundingClientRect(), m = ${x.margin ?? 10};
          const X = Math.max(0, rc.left - m), Y = Math.max(0, ra.top + scrollY - m);
          return { x: X, y: Y, width: Math.min(rc.width + 2 * m, document.documentElement.clientWidth - X), height: Math.min(rb.bottom + scrollY + m - Y, ${x.max || 99999}) }; })()`);
        if (!box) throw new Error('élément introuvable');
        const shot = await send('Page.captureScreenshot', { format: 'png', clip: { ...box, scale: 1 }, captureBeyondViewport: true }, s);
        fs.writeFileSync(path.join(OUT, x.file), Buffer.from(shot.result.data, 'base64'));
        console.log(x.file, Math.round(box.width) + '×' + Math.round(box.height));
      } catch (e) { failed++; console.log('ÉCHEC', x.file || x.url, e.message); }
    }
  }));
  await send('Browser.close');
} finally { chrome.kill(); }
process.exit(failed ? 1 : 0);
