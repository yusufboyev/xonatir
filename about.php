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
      <p><strong>Xon Atir Parfum (Muhammad attar)</strong> — razliv moyli atirlar do‘koni. Sayt, Instagram @xonatir va do‘kon ko‘rinishi bir-biriga mos bo‘lsin: bir xil nom, bir xil aloqa, bir xil mahsulot tanlovi.</p>
      <p>Bizda ayollar, erkaklar va unisex atirlar bor. Tanlashda yordam beramiz va O‘zbekiston bo‘ylab dastavka qilamiz.</p>
      <div class="xn-social" style="margin-top:18px">
        <a class="xn-chip" href="https://www.instagram.com/xonatir" target="_blank" rel="noopener">📷 @xonatir</a>
        <a class="xn-chip" href="https://www.instagram.com/xonatir_bogot" target="_blank" rel="noopener">📷 @xonatir_bogot</a>
        <a class="xn-chip" href="https://t.me/xonatirbot" target="_blank" rel="noopener">✈️ t.me/xonatirbot</a>
      </div>
    </div>
    <div class="stats">
      <div class="stat"><b>Xonqa</b><span>Sud ro‘parasi · eski kinoteatr yonida</span></div>
      <div class="stat"><b>Bog‘ot</b><span>Shifoxana orqa tomoni · @xonatir_bogot</span></div>
      <div class="stat"><b>Razliv</b><span>moyli atirlar · 3 ml dan 30 ml gacha</span></div>
      <div class="stat"><b>Dastavka</b><span>O‘zbekiston bo‘ylab</span></div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
