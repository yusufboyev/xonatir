<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Katalog – ' . SHOP_NAME;
$active = 'menu';
$byCat = [];
foreach (products_all(true) as $p) {
  $byCat[$p['category']][] = $p;
}
$heroData = hero_picks_data(array_slice(products_all(true), 0, 1));

// Tartib: Erkaklar, Ayollar, keyin qolgan kategoriyalar.
$catRank = static function (string $cat): int {
  if (stripos($cat, 'erkak') !== false) return 0;
  if (stripos($cat, 'ayol') !== false) return 1;
  return 2;
};
uksort($byCat, static function (string $a, string $b) use ($catRank): int {
  return [$catRank($a), strtolower($a)] <=> [$catRank($b), strtolower($b)];
});

require __DIR__ . '/partials/header.php';
?>
<section>
  <div class="container">
    <h1 class="section-title">Bizning <span>katalog</span></h1>
    <p class="section-sub">Atir va iforlar bilan tanishing — tanlaganingizni buyurtma qiling</p>
    <div class="cat3d-wrap">
      <div class="cat3d hero3d" id="hero3d" data-cat="<?= e(array_key_first($byCat) ?: 'Unisex') ?>" data-title="">
        <img class="fallback" id="heroFallback" src="assets/img/unisex.svg" alt="3D atir flakoni">
      </div>
      <div class="cat3d-info">
        <b id="c3d-name">XON ATIR</b>
        <span id="c3d-cat">Katalogdan biror atir ustiga sichqonchani olib boring — flakon o‘sha rangga kiradi</span>
        <div class="h3d-hint">Flakonni sichqoncha bilan suring — aylanadi</div>
      </div>
    </div>
    <?php if (!$byCat): ?><p class="section-sub">Hozircha mahsulotlar yo‘q.</p><?php endif; ?>
    <div class="menu-tools">
      <input type="text" placeholder="🔍 Nom, brend yoki ifor notasini qidiring...">
      <button class="chip on" data-c="all">Hammasi</button>
      <?php foreach (array_keys($byCat) as $cat): ?><button class="chip" data-c="<?= e($cat) ?>"><?= e($cat) ?></button><?php endforeach; ?>
    </div>
    <?php foreach ($byCat as $cat => $items): ?>
      <div class="cat-block" data-cat="<?= e($cat) ?>">
        <h3 class="cat-title"><?= e($cat) ?></h3>
        <div class="grid<?= count($items) === 1 ? ' single' : '' ?>">
          <?php foreach ($items as $p) {
            include __DIR__ . '/partials/card.php';
          } ?>
        </div>
      </div>
    <?php endforeach; ?>
    <p class="no-res" hidden>😕 Hech narsa topilmadi. Boshqa so‘z bilan qidirib ko‘ring.</p>
  </div>
</section>
<script type="importmap">{"imports":{"three":"./assets/vendor/three.module.min.js"}}</script>
<script type="application/json" id="heroPicksData">
  <?= json_encode($heroData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="module" src="assets/hero3d.js?v=20261204j"></script>
<?php require __DIR__ . '/partials/footer.php'; ?>