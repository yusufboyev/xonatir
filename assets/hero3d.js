// Xon Atir — bosh sahifadagi 3D atir ko'rgazmasi.
// Bosh sahifa va katalog bir xil 3D flakon modeli (assets/perfume3d.js) dan foydalanadi.
import { createPerfumeDisplay } from './perfume3d.js';

const host = document.getElementById('hero3d');
if (host) init();

function init() {
  const dataEl = document.getElementById('heroPicksData');
  let picks = [];
  try { picks = JSON.parse(dataEl.textContent); } catch (e) { return; }
  if (!picks.length) return;

  const ordersOpen = host.dataset.ordersOpen === '1';
  const badgeEl = document.getElementById('heroPickBadge');
  const nameEl = document.getElementById('heroPickName');
  const priceEl = document.getElementById('heroPickPrice');
  const btnEl = document.getElementById('heroPickBtn');
  const fallbackImg = document.getElementById('heroFallback');

  function renderInfo(p) {
    if (badgeEl) badgeEl.hidden = !p.featured;
    if (nameEl) nameEl.textContent = p.title;
    if (priceEl) priceEl.innerHTML = p.price + (p.ml > 0 ? ' <span>/ ' + p.sizeLabel + '</span>' : '');
    if (btnEl && ordersOpen) btnEl.href = p.href;
    if (fallbackImg) { fallbackImg.src = p.img; fallbackImg.alt = p.title; }
  }

  const display = createPerfumeDisplay(host, {
    category: categoryFor(picks[0]),
    title: picks[0].name || picks[0].title || 'XON ATIR',
    styleKey: picks[0].title || picks[0].name || 'XON ATIR',
    liquidHex: /^#[0-9a-f]{6}$/i.test(picks[0].color || '') ? picks[0].color : '',
  });

  let idx = 0;
  function show(i) {
    idx = (i + picks.length) % picks.length;
    const p = picks[idx];
    renderInfo(p);
    if (!display) return;
    const category = categoryFor(p);
    display.setPalette(category, p.title || p.name);
    display.setStyle(p.title || p.name, category);
    if (/^#[0-9a-f]{6}$/i.test(p.color || '')) display.setLiquidHex(p.color);
    display.setLabel(p.name || p.title, p.brand || 'XON ATIR');
  }
  show(0);

  // ===== Strelka tugmalari =====
  const wrap = host.closest('.hero3d-wrap') || document;
  const prevBtn = wrap.querySelector('.hero-arrow-prev');
  const nextBtn = wrap.querySelector('.hero-arrow-next');
  if (prevBtn) prevBtn.onclick = () => show(idx - 1);
  if (nextBtn) nextBtn.onclick = () => show(idx + 1);
}

function categoryFor(p) {
  if (p.hue === 'women') return 'Ayollar';
  if (p.hue === 'men') return 'Erkaklar';
  return 'Unisex';
}
