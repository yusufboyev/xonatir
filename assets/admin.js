// Rasmni yuklashdan oldin brauzerning o'zida kichraytirish (WebP)
(function () {
  function kb(n) { return n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.round(n / 1024) + ' KB'; }
  document.querySelectorAll('input[type=file][data-max]').forEach(function (inp) {
    var info = document.createElement('div');
    info.className = 'hint';
    inp.parentNode.insertBefore(info, inp.nextSibling);
    inp.addEventListener('change', function () {
      var f = inp.files[0];
      if (!f || !/^image\/(png|jpeg|webp)$/.test(f.type)) return;
      info.textContent = '⏳ Rasm kichraytirilmoqda...';
      var img = new Image(), url = URL.createObjectURL(f);
      img.onload = function () {
        var max = +inp.dataset.max || 1000, k = Math.min(1, max / Math.max(img.width, img.height));
        var w = Math.round(img.width * k), h = Math.round(img.height * k);
        var c = document.createElement('canvas'); c.width = w; c.height = h;
        c.getContext('2d').drawImage(img, 0, 0, w, h);
        URL.revokeObjectURL(url);
        c.toBlob(function (b) {
          if (!b || b.type !== 'image/webp' || b.size >= f.size) { info.textContent = 'Rasm oʻz holicha yuklanadi (' + kb(f.size) + ')'; return; }
          try {
            var nf = new File([b], f.name.replace(/\.\w+$/, '') + '.webp', { type: 'image/webp' });
            var dt = new DataTransfer(); dt.items.add(nf); inp.files = dt.files;
            info.textContent = '✅ Rasm kichraytirildi: ' + kb(f.size) + ' → ' + kb(b.size) + ' (' + w + '×' + h + ')';
          } catch (e) { info.textContent = 'Rasm oʻz holicha yuklanadi (' + kb(f.size) + ')'; }
        }, 'image/webp', 0.82);
      };
      img.onerror = function () { URL.revokeObjectURL(url); info.textContent = ''; };
      img.src = url;
    });
  });
})();

// Hajm (ml) va narx qatorlari
(function () {
  var box = document.getElementById('sizeRows'); if (!box) return;
  var digits = function (v) { return parseInt(String(v).replace(/\D/g, ''), 10) || 0; };
  document.getElementById('addSize').onclick = function () {
    var r = box.lastElementChild.cloneNode(true);
    r.querySelectorAll('input').forEach(function (i) { i.value = ''; });
    box.appendChild(r); r.querySelector('input').focus();
  };
  box.addEventListener('click', function (e) {
    var b = e.target.closest('.rm'); if (!b) return;
    if (box.children.length > 1) b.parentNode.remove(); else b.parentNode.querySelectorAll('input').forEach(function (i) { i.value = ''; });
  });
  document.getElementById('calc').onclick = function () {
    var per = digits(document.getElementById('perml').value);
    if (!per) { alert('Avval 1 ml narxini yozing'); return; }
    box.querySelectorAll('.size-row').forEach(function (r) {
      var ins = r.querySelectorAll('input'), ml = digits(ins[0].value);
      if (ml) ins[1].value = ml * per;
    });
  };
})();
