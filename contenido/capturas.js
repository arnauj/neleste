// Genera media/noticias/<slug>.jpg (imagen destacada estática) a partir de cada SVG animado.
// Uso: node contenido/capturas.js
const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');
const dir = path.join(__dirname, '..', 'media', 'noticias');
(async () => {
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: 1200, height: 500 } });
  for (const f of fs.readdirSync(dir).filter((x) => x.endsWith('.svg'))) {
    const jpg = path.join(dir, f.replace(/\.svg$/, '.jpg'));
    await p.goto('file://' + path.join(dir, f));
    await p.waitForTimeout(1600);
    await p.screenshot({ path: jpg, type: 'jpeg', quality: 86 });
  }
  await b.close();
})();
