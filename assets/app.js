(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };
  var fine = window.matchMedia && matchMedia('(pointer:fine)').matches;

  // Preloader
  function hidePre() { var p = $('#pre'); if (p) p.classList.add('off'); }
  addEventListener('load', function () { setTimeout(hidePre, 500); });
  setTimeout(hidePre, 2500);

  // Skroll chizig'i va tepaga tugmasi
  var prog = $('#prog'), topB = $('#top');
  function sc() {
    var h = document.documentElement, m = h.scrollHeight - h.clientHeight;
    prog.style.width = (m > 0 ? h.scrollTop / m * 100 : 0) + '%';
    topB.classList.toggle('on', h.scrollTop > 500);
  }
  addEventListener('scroll', sc, { passive: true }); sc();
  topB.onclick = function () { scrollTo({ top: 0, behavior: 'smooth' }); };

  // Yopishib turuvchi navbar: balandligi va skrolldagi soyasi
  var hdr = $('.site-header');
  if (hdr) {
    var setHdrH = function () { document.documentElement.style.setProperty('--header-h', hdr.offsetHeight + 'px'); };
    var hdrSc = function () { hdr.classList.toggle('scrolled', (window.scrollY || document.documentElement.scrollTop) > 8); };
    setHdrH();
    addEventListener('resize', setHdrH, { passive: true });
    addEventListener('load', setHdrH);
    addEventListener('scroll', hdrSc, { passive: true });
    hdrSc();
  }

  // Sichqoncha nuri
  var g = $('#glow');
  if (fine) addEventListener('mousemove', function (e) { g.style.left = e.clientX + 'px'; g.style.top = e.clientY + 'px'; });

  // Mobil menyu
  var nt = $('.nav-toggle');
  if (nt) nt.onclick = function () { $('.nav-links').classList.toggle('open'); };

  // Paydo bo'lish animatsiyasi
  var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      var el = e.target; el.classList.add('in'); io.unobserve(el);
      setTimeout(function () { el.classList.remove('rv', 'in'); el.style.transitionDelay = ''; }, 1100);
    });
  }, { threshold: .1 }) : null;
  $$('.card,.feat div,.stat,.section-title,.cta,.rev,.contact-item,.about-text,.opt').forEach(function (el, i) {
    if (!io) return;
    el.classList.add('rv'); el.style.transitionDelay = (i % 4) * 80 + 'ms'; io.observe(el);
  });

  // Raqamlar sanaladi
  $$('.stat b').forEach(function (b) {
    var m = b.textContent.match(/^([\d\s]+)(.*)$/); if (!m || !io) return;
    var n = parseInt(m[1].replace(/\s/g, ''), 10), suf = m[2], done = false;
    new IntersectionObserver(function (es, ob) {
      if (!es[0].isIntersecting || done) return; done = true; ob.disconnect();
      var t0 = performance.now();
      (function step(t) {
        var k = Math.min(1, (t - t0) / 1400), v = Math.round(n * (1 - Math.pow(1 - k, 3)));
        b.textContent = String(v).replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + suf;
        if (k < 1) requestAnimationFrame(step);
      })(t0);
    }).observe(b);
  });

  // Yozuv "terilishi"
  var ty = $('.typed');
  if (ty) {
    var words = JSON.parse(ty.getAttribute('data-typed')), wi = 0, ci = 0, del = false;
    (function tick() {
      var w = words[wi];
      ty.textContent = w.slice(0, ci);
      if (!del && ci === w.length) { del = true; return setTimeout(tick, 1400); }
      if (del && ci === 0) { del = false; wi = (wi + 1) % words.length; }
      ci += del ? -1 : 1;
      setTimeout(tick, del ? 40 : 90);
    })();
  }

  // Uchib yuruvchi taomlar
  var fl = $('#float');
  if (fl) {
    var em = ['✨', '🌸', '💎', '🌹', '⭐'];
    for (var i = 0; i < 12; i++) {
      var s = document.createElement('span'); s.className = 'fl'; s.textContent = em[i % em.length];
      s.style.left = Math.random() * 100 + '%'; s.style.fontSize = (1.2 + Math.random() * 1.6) + 'rem';
      s.style.animationDuration = (10 + Math.random() * 12) + 's'; s.style.animationDelay = (-Math.random() * 20) + 's';
      fl.appendChild(s);
    }
  }

  // Flakonni bossangiz — emoji yomg'iri
  var hi = $('.hero-img img');
  if (hi) hi.onclick = function (e) {
    var em2 = ['✨', '🌸', '💎', '🌹', '💖', '⭐'];
    for (var i = 0; i < 16; i++) (function () {
      var b = document.createElement('span'); b.className = 'burst'; b.textContent = em2[Math.floor(Math.random() * em2.length)];
      b.style.left = e.clientX + 'px'; b.style.top = e.clientY + 'px'; document.body.appendChild(b);
      var a = Math.random() * Math.PI * 2, d = 90 + Math.random() * 150;
      requestAnimationFrame(function () {
        b.style.transform = 'translate(' + Math.cos(a) * d + 'px,' + (Math.sin(a) * d - 60) + 'px) rotate(' + (Math.random() * 360) + 'deg)'; b.style.opacity = 0;
      });
      setTimeout(function () { b.remove(); }, 1000);
    })();
  };

  // Kartochkalar 3D egilishi
  if (fine) $$('.card,.feat div').forEach(function (c) {
    c.addEventListener('mousemove', function (e) {
      if (c.classList.contains('rv')) return;
      var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      c.style.setProperty('--mx', (x + .5) * 100 + '%'); c.style.setProperty('--my', (y + .5) * 100 + '%');
      c.style.transform = 'perspective(700px) rotateY(' + x * 10 + 'deg) rotateX(' + -y * 10 + 'deg) translateY(-6px)';
    });
    c.addEventListener('mouseleave', function () { c.style.transform = ''; });
  });

  // Mahsulot haqida to'liq ma'lumot va hajm tanlash oynasi
  var productModal = $('#product-modal');
  if (productModal) {
    var modalImage = $('#product-modal-image', productModal);
    var modalTitle = $('#product-modal-title', productModal);
    var modalCategory = $('#product-modal-category', productModal);
    var modalDescription = $('#product-modal-description', productModal);
    var modalSize = $('#product-modal-size', productModal);
    var modalPrice = $('#product-modal-price', productModal);
    var modalOrder = $('#product-modal-order', productModal);
    var lastProductTrigger = null;

    function closeProductModal() {
      productModal.hidden = true;
      document.body.classList.remove('modal-open');
      if (lastProductTrigger) lastProductTrigger.focus();
    }

    function updateModalPrice() {
      var selected = modalSize.options[modalSize.selectedIndex];
      if (!selected) return;
      modalPrice.textContent = selected.dataset.price;
      modalOrder.href = 'order.php?add=' + modalOrder.dataset.productId + '&ml=' + selected.value;
    }

    function openProductModal(card) {
      var sizes;
      try {
        sizes = JSON.parse(card.dataset.productSizes || '[]');
      } catch (error) {
        return;
      }
      if (!sizes.length) return;

      lastProductTrigger = card;
      modalImage.src = card.dataset.productImage;
      modalImage.alt = card.dataset.productTitle;
      modalTitle.textContent = card.dataset.productTitle;
      var categoryBlock = card.closest('.cat-block');
      modalCategory.textContent = categoryBlock ? categoryBlock.dataset.cat : 'Xushbo‘y atir';
      modalDescription.textContent = card.dataset.productDescription || 'Xushbo‘y atir.';
      modalSize.textContent = '';
      sizes.forEach(function (size) {
        var option = document.createElement('option');
        option.value = size.ml;
        option.dataset.price = new Intl.NumberFormat('uz-UZ').format(size.price) + ' so‘m';
        option.textContent = (size.ml > 0 ? size.ml + ' ml' : 'Dona') + ' — ' + option.dataset.price;
        modalSize.appendChild(option);
      });

      modalOrder.dataset.productId = card.dataset.productId;
      modalOrder.hidden = card.dataset.ordersOpen !== '1';
      modalSize.onchange = updateModalPrice;
      updateModalPrice();
      productModal.hidden = false;
      document.body.classList.add('modal-open');
      $('.product-modal-close', productModal).focus();
    }

    document.addEventListener('click', function (event) {
      var close = event.target.closest('[data-modal-close]');
      if (close) {
        closeProductModal();
        return;
      }
      var card = event.target.closest('.card[data-product-id]');
      if (card && !event.target.closest('a,button,select,input')) openProductModal(card);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !productModal.hidden) closeProductModal();
      if ((event.key === 'Enter' || event.key === ' ') && event.target.matches('.card[data-product-id]')) {
        event.preventDefault();
        openProductModal(event.target);
      }
    });
  }

  // Fikrlar aylanib turadi
  var rv = $$('.rev blockquote');
  if (rv.length) { var ri = 0; rv[0].classList.add('on'); setInterval(function () { rv[ri].classList.remove('on'); ri = (ri + 1) % rv.length; rv[ri].classList.add('on'); }, 4000); }

  // Menyu: qidiruv va kategoriya filtri
  var tools = $('.menu-tools');
  if (tools) {
    var q = $('input', tools), cat = 'all', blocks = $$('.cat-block'), none = $('.no-res');
    function normalizeSearch(value) {
      return String(value || '').toLocaleLowerCase('uz')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/\s+/g, ' ')
        .trim();
    }
    function apply() {
      var terms = normalizeSearch(q.value).split(' ').filter(Boolean), any = false;
      blocks.forEach(function (b) {
        var show = 0;
        $$('.card', b).forEach(function (c) {
          var searchData = c.dataset.search || '';
          var cyrillicSearchData = window.xonatirToCyrillic ? window.xonatirToCyrillic(searchData) : '';
          var searchable = normalizeSearch(searchData + ' ' + cyrillicSearchData + ' ' + c.textContent);
          var matchesSearch = terms.every(function (term) { return searchable.indexOf(term) !== -1; });
          var ok = (cat === 'all' || b.dataset.cat === cat) && matchesSearch;
          c.style.display = ok ? '' : 'none'; if (ok) show++;
        });
        b.style.display = show ? '' : 'none'; if (show) any = true;
      });
      none.hidden = any;
    }
    q.oninput = apply;
    $$('.chip', tools).forEach(function (ch) {
      ch.onclick = function () {
        $$('.chip', tools).forEach(function (x) { x.classList.remove('on'); });
        ch.classList.add('on'); cat = ch.dataset.c; apply();
      };
    });
  }

  // Hajm (ml) tanlash: narx va havola o'zgaradi
  document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('.card .sz');
    if (!b) return;
    var card = b.closest('.card');
    $$('.sz', card).forEach(function (x) { x.classList.remove('on'); });
    b.classList.add('on');
    $('.price', card).textContent = b.dataset.price;
    var a = $('.order-btn', card);
    a.href = a.href.replace(/ml=\d+/, 'ml=' + b.dataset.ml);
  });

})();
