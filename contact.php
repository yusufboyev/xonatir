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
      <div class="contact-item">
        <div class="ico">📞</div>
        <h4>Telefon</h4>
        <p><a href="tel:<?= e($tel) ?>"><?= e(SHOP_PHONE) ?></a><br><a href="tel:<?= e($tel2) ?>"><?= e(SHOP_PHONE2) ?></a></p>
      </div>
      <div class="contact-item">
        <div class="ico">✈️</div>
        <h4>Telegram</h4>
        <p><a href="<?= e(SHOP_TELEGRAM) ?>" target="_blank" rel="noopener">xonatir</a><br><a href="https://t.me/xonatirbot" target="_blank" rel="noopener">xonatirbot</a></p>
      </div>
      <div class="contact-item">
        <div class="ico">📷</div>
        <h4>Instagram</h4>
        <p><a href="<?= e(SHOP_INSTAGRAM) ?>" target="_blank" rel="noopener">@xonatir</a><br><a href="https://www.instagram.com/xonatir_bogot" target="_blank" rel="noopener">@xonatir_bogot</a></p>
      </div>
      <div class="contact-item">
        <div class="ico">📍</div>
        <h4>Manzil</h4><a class="link" href="https://www.google.com/maps/place/XonAtir+parfum+%D0%A5%D0%BE%D0%BD%D0%90%D1%82%D0%B8%D1%80/@41.4739592,60.7816099,19z/data=!4m6!3m5!1s0x41dfc3005dbe9361:0x3c25653b8e23bbd7!8m2!3d41.473941!4d60.7817179!16s%2Fg%2F11x6l6c_cn?entry=ttu&g_ep=EgoyMDI2MTIwMi4wIKXMDSoASAFQAw%3D%3D">xonqa</a>
        <br><a href=""></a>
      </div>
      <div class="contact-item">
        <div class="ico">🕒</div>
        <h4>Buyurtma vaqti</h4>
        <p><?= e(SHOP_ORDER_OPEN) ?> – <?= e(SHOP_ORDER_CLOSE) ?></p>
      </div>
    </div>


  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>