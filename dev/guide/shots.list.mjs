// Vues du guide Sections du menu. Les modules encore en développement sur le poste sont retirés de la page avant la capture
// (rien n'est enregistré) : liste dans la variable d'environnement GUIDE_MASQUER, séparée par des virgules (nom affiché
// ou dossier ; un titre de section aussi).
const hide = JSON.stringify((process.env.GUIDE_MASQUER || '').split(',').filter(Boolean));
const net = `const H = ${hide}; const own = (c) => (c.querySelector('code, b')?.textContent || c.textContent).trim();
  $$('#Content tr').forEach((r) => {
    if ([...r.children].slice(0, 3).some((c) => H.includes(own(c)) || H.includes(c.textContent.trim())) || [...r.querySelectorAll('input[type=text]')].some((i) => H.includes(i.value))) r.remove();
  });`;
// Menu Modules ouvert (survol), sans les mêmes modules ; une section vidée perd son titre.
const menu = `const H = ${hide}; window.MENU = $$('li.MenuTitle').find((l) => l.firstElementChild.textContent.trim() === 'Modules');
  const own = (l) => (l.firstElementChild && l.firstElementChild.tagName !== 'UL' ? l.firstElementChild.textContent : l.textContent).trim();
  [...MENU.querySelector('ul').children].forEach((l) => {
    if (l.tagName !== 'LI' || !H.includes(own(l))) return;
    if (!l.querySelector('a') && l.previousElementSibling?.tagName === 'HR') l.previousElementSibling.remove();
    l.remove();
  });`;
const url = 'ZZ_MES_MODULES/admin/sections.php';
const v = (file, from, to, x = {}) => ({ tour: 'DEMOGRF', file, url, pre: net, from, to, box: "document.querySelector('.zzm-head')", ...x });
export default [
  { tour: 'DEMOGRF', file: 'menu-sections.png', url, width: 1500, pre: menu, hover: 'MENU.firstElementChild', from: 'MENU', to: "MENU.querySelector('ul')", box: "MENU.querySelector('ul')" },
  v('page-haut.png', "document.querySelector('.zzm-head')", "card('État du module')"),
  v('sections.png', "$$('#Content .card').find((e) => e.querySelector('h3')?.textContent.trim().startsWith('Sections'))"),
  v('modules-du-menu.png', "card('Modules du menu')"),
  v('liste-par-defaut.png', "card('Revenir à la liste')"),
  v('dossiers.png', "card('Dossiers')"),
];
