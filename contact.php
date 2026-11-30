<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Aloqa – ' . SHOP_NAME;
$active = 'contact';
$tel = preg_replace('/[^+\d]/', '', SHOP_PHONE);
$tel2 = preg_replace('/[^+\d]/', '', SHOP_PHONE2);
require __DIR__ . '/partials/header.php';
?>
<section>
  <div class="container">
    <h1 class="section-title"><span>Aloqa</span></h1>
    <p class="section-sub">Qo‘ng‘iroq qiling, yozing yoki do‘konimizga keling</p>
    <div class="contact-grid">
      <div class="contact-item"><div class="ico">📞</div><h4>Telefon</h4><p><a href="tel:<?= e($tel) ?>"><?= e(SHOP_PHONE) ?></a><br><a href="tel:<?= e($tel2) ?>"><?= e(SHOP_PHONE2) ?></a></p></div>
      <div class="contact-item"><div class="ico">✈️</div><h4>Telegram</h4><p><a href="<?= e(SHOP_TELEGRAM) ?>" target="_blank" rel="noopener">@xonatir</a></p></div>
      <div class="contact-item"><div class="ico">📷</div><h4>Instagram</h4><p><a href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">@xonatir</a></p></div>
      <div class="contact-item"><div class="ico">📍</div><h4>Manzil</h4><p><?= e(SHOP_ADDRESS) ?></p></div>
      <div class="contact-item"><div class="ico">🕒</div><h4>Buyurtma vaqti</h4><p><?= e(SHOP_ORDER_OPEN) ?> – <?= e(SHOP_ORDER_CLOSE) ?></p></div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
