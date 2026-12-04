<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Aloqa – ' . SHOP_NAME;
$active = 'contact';
$tel = preg_replace('/[^+\d]/', '', SHOP_PHONE);
$tel2 = preg_replace('/[^+\d]/', '', SHOP_PHONE2);
require __DIR__ . '/partials/header.php';
?>
<section>
  <div class="container xn-sync">
    <h1 class="section-title"><span>Aloqa</span></h1>
    <p class="section-sub">Sayt, Instagram va do‘kon ma’lumotlari bir xil bo‘lsin: qo‘ng‘iroq qiling, yozing yoki filialga keling.</p>

    <div class="contact-grid">
      <div class="contact-item"><div class="ico">📞</div><h4>Telefon</h4><p><a href="tel:<?= e($tel) ?>"><?= e(SHOP_PHONE) ?></a><br><a href="tel:<?= e($tel2) ?>"><?= e(SHOP_PHONE2) ?></a></p></div>
      <div class="contact-item"><div class="ico">✈️</div><h4>Telegram</h4><p><a href="<?= e(SHOP_TELEGRAM) ?>" target="_blank" rel="noopener">@xonatir</a><br><a href="https://t.me/xonatirbot" target="_blank" rel="noopener">t.me/xonatirbot</a></p></div>
      <div class="contact-item"><div class="ico">📷</div><h4>Instagram</h4><p><a href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">@xonatir</a><br><a href="https://www.instagram.com/xonatir_bogot" target="_blank" rel="noopener">@xonatir_bogot</a></p></div>
      <div class="contact-item"><div class="ico">📍</div><h4>Manzil</h4><p><?= e(SHOP_ADDRESS) ?></p></div>
      <div class="contact-item"><div class="ico">🕒</div><h4>Buyurtma vaqti</h4><p><?= e(SHOP_ORDER_OPEN) ?> – <?= e(SHOP_ORDER_CLOSE) ?></p></div>
    </div>

    <div class="xn-grid" style="margin-top:22px">
      <article class="contact-item">
        <span class="xn-chip">📍 Xonqa</span>
        <p style="margin-top:12px">Xonqa sh., Sud ro‘parasi (eski kinoteatr yonida).<br>Buyurtma vaqti: <?= e(SHOP_ORDER_OPEN) ?>–<?= e(SHOP_ORDER_CLOSE) ?>.</p>
      </article>
      <article class="contact-item">
        <span class="xn-chip">📍 Bog‘ot</span>
        <p style="margin-top:12px">Bog‘ot, Shifoxana orqa tomoni.<br>09:00–19:00. Instagram: @xonatir_bogot.</p>
      </article>
      <article class="contact-item">
        <span class="xn-chip">📍 Urganch</span>
        <p style="margin-top:12px">Urganch.sh filiali.<br>10:00–22:00. Instagram: @xonatir.</p>
      </article>
    </div>

    <p class="xn-note" style="margin-top:18px">O‘zbekiston bo‘ylab dastavka mavjud. Ma’lumotlar sayt, @xonatir va @xonatir_bogot hisoblari bilan bir xil ko‘rsatilgan.</p>

    <div class="contact-item" style="margin-top:18px">
      <div class="ico">📍</div>
      <h4>Manzil</h4>
      <p><?= e(SHOP_ADDRESS) ?></p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
