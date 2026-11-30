<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Biz haqimizda – ' . SHOP_NAME;
$active = 'about';
require __DIR__ . '/partials/header.php';
?>
<section class="about">
  <div class="container about-grid">
    <div class="about-text">
      <h1 class="section-title" style="text-align:left">Biz <span>haqimizda</span></h1>
      <p>Xon Atir Parfum (Muhammad attar) — Xonqa shahrida, Sud ro‘parasida joylashgan razliv moyli atirlar do‘koni.</p>
      <p>Bizda ayollar, erkaklar va unisex atirlar bor. Tanlashda yordam beramiz va O‘zbekiston bo‘ylab dastavka qilamiz.</p>
    </div>
    <div class="stats">
      <div class="stat"><b>Xonqa</b><span>Sud ro‘parasi</span></div>
      <div class="stat"><b>Razliv</b><span>moyli atirlar</span></div>
      <div class="stat"><b>Dastavka</b><span>O‘zbekiston bo‘ylab</span></div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
