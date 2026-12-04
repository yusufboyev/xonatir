import { createPerfumeDisplay } from './perfume3d.js?v=20261204c';

const host = document.getElementById('cat3d');
if (host) {
  const display = createPerfumeDisplay(host, {
    category: host.dataset.cat || 'Unisex',
    title: 'XON ATIR',
  });

  if (display) {
    const name = document.getElementById('c3d-name');
    const category = document.getElementById('c3d-cat');
    let activeCard = null;

    function showCard(card) {
      const block = card.closest('.cat-block');
      const title = card.querySelector('h3');
      const cat = block ? block.dataset.cat : 'Unisex';
      const titleText = title ? title.textContent.trim() : 'XON ATIR';
      display.setPalette(cat);
      display.setLabel(titleText);
      display.setStyle(titleText, cat);
      const liquidHex = card.dataset.liquidColor;
      if (liquidHex) display.setLiquidHex(liquidHex);
      if (name) name.textContent = titleText;
      if (category) category.textContent = cat;
    }

    document.addEventListener('pointerover', (event) => {
      const card = event.target.closest && event.target.closest('.card');
      if (!card || card === activeCard) return;
      activeCard = card;
      showCard(card);
    });
    document.addEventListener('focusin', (event) => {
      const card = event.target.closest && event.target.closest('.card');
      if (!card) return;
      activeCard = card;
      showCard(card);
    });
    document.querySelectorAll('.chip[data-c]').forEach((chip) => {
      chip.addEventListener('click', () => {
        activeCard = null;
        const cat = chip.dataset.c === 'all' ? host.dataset.cat || 'Unisex' : chip.dataset.c;
        display.setPalette(cat);
        display.setLabel('XON ATIR');
        display.setStyle(cat === 'Unisex' ? 'XON ATIR' : cat, cat);
        if (name) name.textContent = 'XON ATIR';
        if (category) category.textContent = chip.dataset.c === 'all' ? 'Hammasi' : cat;
      });
    });
  }
}
