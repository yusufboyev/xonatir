<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = SHOP_NAME . ' Parfum – xushbo‘y atirlar do‘koni';
$active = 'home';
$top = array_slice(products_all(true), 0, 6);
$heroPicks = home_products(4);
$heroData = hero_picks_data($heroPicks);
$first = $heroData[0] ?? null;
$customHero = hero_img() !== 'assets/img/hero.svg';
require __DIR__ . '/partials/header.php';
?>
<div class="hero2">
  <div class="wrap">
    <div>
      <span class="tag">✨ Xushboylanib yuring</span>
      <h1>Sizga mos <br> <span class="typed" data-typed='["xushbo‘y atir","o‘z hididingiz","sovg‘a uchun atir"]'></span></h1>
      <?php if ($customHero || !$first): ?>
        <p>Razliv moyli atirlar: ayollar, erkaklar va unisex. Katalogdan tanlang, buyurtma bering — xodimimiz o‘zi qo‘ng‘iroq qiladi.</p>
        <a class="btn" href="menu.php">Katalogni ko‘rish</a>
        <a class="btn btn-outline" href="order.php">Savat</a>
      <?php else: ?>
        <div class="hero-pick" id="heroPick">
          <span class="hero-pick-badge" id="heroPickBadge" <?= $first['featured'] ? '' : ' hidden' ?>>⭐ Mashhur</span>
          <div class="hero-pick-name" id="heroPickName"><?= e($first['title']) ?></div>
          <div class="hero-pick-price" id="heroPickPrice"><?= e($first['price']) ?><?php if ($first['ml'] > 0): ?> <span>/ <?= e($first['sizeLabel']) ?></span><?php endif; ?></div>
          <?php if (orders_open()): ?>
            <a class="btn" id="heroPickBtn" href="<?= e($first['href']) ?>">Savat</a>
          <?php else: ?>
            <a class="btn off" href="#" onclick="return false">Yopiq</a>
          <?php endif; ?>
          <a class="btn btn-outline" href="menu.php">Katalogni ko‘rish</a>
        </div>
      <?php endif; ?>
    </div>
    <?php if ($customHero): ?>
      <div><img class="hero-photo" src="<?= e(hero_img()) ?>" alt="Xon Atir Parfum"></div>
    <?php elseif ($first): ?>
      <div class="hero3d-wrap">
        <?php if (count($heroData) > 1): ?><button type="button" class="hero-arrow hero-arrow-prev" aria-label="Oldingi atir">‹</button><?php endif; ?>
        <div class="hero3d" id="hero3d" data-orders-open="<?= orders_open() ? '1' : '0' ?>">
          <img class="fallback" id="heroFallback" src="<?= e($first['img']) ?>" alt="<?= e($first['title']) ?>">
        </div>
        <?php if (count($heroData) > 1): ?><button type="button" class="hero-arrow hero-arrow-next" aria-label="Keyingi atir">›</button><?php endif; ?>
      </div>
      <script type="application/json" id="heroPicksData">
        <?= json_encode($heroData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
      </script>
    <?php endif; ?>
  </div>
</div>
<section>
  <div class="container">
    <h2 class="section-title">Nega <span>Xon Atir?</span></h2>
    <p class="section-sub">Atir tanlash oson bo‘lsin</p>
    <div class="feat">
      <div><i>🌸</i><b>Keng tanlov</b><span>Ayollar, erkaklar va unisex</span></div>
      <div><i>💎</i><b>Tanlashda yordam</b><span>Xodimimiz maslahat beradi</span></div>
      <div><i>🚚</i><b>Yetkazib berish</b><span>O‘zbekiston bo‘ylab dastavka</span></div>
      <div><i>🎁</i><b>Sovg‘a uchun</b><span>Yaqinlaringizga xushbo‘y sovg‘a</span></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="section-title">Yangi <span>atirlar</span></h2>
    <p class="section-sub">Katalogdan tanlangan xushbo‘ylar</p>
    <div class="grid<?= count($top) === 1 ? ' single' : '' ?>">
      <?php foreach ($top as $p) {
        include __DIR__ . '/partials/card.php';
      } ?>
    </div>
    <p style="text-align:center;margin-top:30px"><a class="btn btn-outline" href="menu.php">Hamma katalog →</a></p>
  </div>
</section>

<div class="cta rv">
  <h2>O‘zingizga mos iforni kashf eting ✨</h2>
  <p>Atirlarimiz bilan tanishing — sizga yoqqanini buyurtma qiling.</p>
  <a class="btn" href="menu.php">Atirlarni ko‘rish</a>
</div>
<?php if ($first && !$customHero): ?>
  <script type="importmap">{"imports":{"three":"./assets/vendor/three.module.min.js"}}</script>
  <script type="module" src="assets/hero3d.js"></script>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>