<?php
$sz = product_sizes($p);
$first = $sz[0];
$searchFields = [
    product_title($p),
    (string)($p['brand'] ?? ''),
    (string)($p['name'] ?? ''),
    (string)($p['description'] ?? ''),
    (string)($p['category'] ?? ''),
];
foreach (($p['notes'] ?? []) as $notes) {
    if (is_array($notes)) {
        $searchFields = array_merge($searchFields, $notes);
    }
}
?>
<div class="card" tabindex="0" role="button" aria-label="<?= e(product_title($p)) ?> haqida ma’lumot" data-search="<?= e(implode(' ', $searchFields)) ?>" data-product-id="<?= (int)$p['id'] ?>" data-product-title="<?= e(product_title($p)) ?>" data-product-description="<?= e($p['description'] ?? '') ?>" data-product-image="<?= e(product_img($p)) ?>" data-product-sizes="<?= e(json_encode($sz, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>" data-liquid-color="<?= e($p['color'] ?? '') ?>" data-orders-open="<?= orders_open() ? '1' : '0' ?>">
  <div class="card-img"><img src="<?= e(product_img($p)) ?>" alt="<?= e($p['name']) ?>" loading="lazy"></div>
  <div class="card-body">
    <?php if (!empty($p['brand'])): ?><div class="brand" data-lang-ignore><?= e($p['brand']) ?></div><?php endif; ?>
    <h3 data-lang-ignore><?= e($p['name']) ?></h3>
    <p><?= e($p['description']) ?></p>
    <?php if (count($sz) > 1 || $first['ml'] > 0): ?>
      <div class="sizes">
        <?php foreach ($sz as $i => $z): ?>
          <button type="button" class="sz<?= $i === 0 ? ' on' : '' ?>" data-ml="<?= (int)$z['ml'] ?>" data-price="<?= e(format_price($z['price'])) ?>"><?= e(size_label($z['ml'])) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="card-foot">
      <span class="price"><?= e(format_price($first['price'])) ?></span>
      <?php if (orders_open()): ?><a class="order-btn" href="order.php?add=<?= (int)$p['id'] ?>&ml=<?= (int)$first['ml'] ?>">Savat</a><?php else: ?><a class="order-btn off" href="#" onclick="return false">Yopiq</a><?php endif; ?>
    </div>
  </div>
</div>
