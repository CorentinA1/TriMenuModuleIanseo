// dev/guide/build.mjs — guide utilisateur en PDF (docs/GUIDE-UTILISATEUR.pdf) à partir de dev/guide/guide.html.
//
//   node dev/guide/build.mjs
//
// Chrome headless (protocole DevTools, Page.printToPDF) : A4, marges, pied de page « titre · page n / N ».
// Les images viennent de docs/img/ (captures sur une compétition fictive uniquement).
import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const SRC = path.join(HERE, 'guide.html');
const OUT = path.resolve(HERE, '..', '..', 'docs', 'GUIDE-UTILISATEUR.pdf');
const CHROME = 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

const title = (fs.readFileSync(SRC, 'utf8').match(/<title>([^<]*)<\/title>/) || [, 'Guide utilisateur'])[1];
const port = 9340 + Math.floor(Math.random() * 50);
const chrome = spawn(CHROME, ['--headless=new', '--disable-gpu', `--remote-debugging-port=${port}`,
  `--user-data-dir=${path.join(os.tmpdir(), 'guide-pdf-' + port)}`, 'about:blank'], { stdio: 'ignore' });
let ws;
try {
  let targets;
  for (let i = 0; i < 50 && !targets; i++) {
    try { targets = await (await fetch(`http://127.0.0.1:${port}/json`)).json(); } catch { await sleep(200); }
  }
  ws = new WebSocket(targets.find((t) => t.type === 'page').webSocketDebuggerUrl);
  await new Promise((r) => ws.addEventListener('open', r, { once: true }));
  let id = 0;
  const pending = new Map();
  const waiters = [];
  ws.addEventListener('message', (e) => {
    const m = JSON.parse(e.data);
    if (m.id && pending.has(m.id)) { pending.get(m.id)(m); pending.delete(m.id); }
    if (m.method) waiters.filter((w) => w.method === m.method).forEach((w) => w.resolve(m));
  });
  const send = (method, params = {}) => new Promise((resolve) => { const n = ++id; pending.set(n, resolve); ws.send(JSON.stringify({ id: n, method, params })); });
  const once = (method) => new Promise((resolve) => { const w = { method, resolve: (m) => { waiters.splice(waiters.indexOf(w), 1); resolve(m); } }; waiters.push(w); });

  await send('Page.enable');
  const loaded = once('Page.loadEventFired');
  await send('Page.navigate', { url: pathToFileURL(SRC).href });
  await loaded;
  await sleep(800);
  const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;');
  const r = await send('Page.printToPDF', {
    paperWidth: 8.27, paperHeight: 11.69, marginTop: 0.6, marginBottom: 0.7, marginLeft: 0.6, marginRight: 0.6,
    printBackground: true, preferCSSPageSize: true, displayHeaderFooter: true,
    headerTemplate: '<span></span>',
    footerTemplate: `<div style="width:100%;font:8px Arial,sans-serif;color:#667;padding:0 14mm;display:flex;justify-content:space-between">
      <span>${esc(title)}</span><span><span class="pageNumber"></span> / <span class="totalPages"></span></span></div>`,
  });
  if (!r.result) throw new Error(JSON.stringify(r.error));
  fs.writeFileSync(OUT, Buffer.from(r.result.data, 'base64'));
  console.log(path.relative(process.cwd(), OUT), Math.round(fs.statSync(OUT).size / 1024) + ' Ko');
} finally {
  try { ws && ws.close(); } catch {}
  chrome.kill();
}
