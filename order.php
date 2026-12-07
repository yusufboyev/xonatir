<?php
require_once __DIR__ . '/config/db.php';
if (!orders_open()) {
  closed_page();
  exit;
}
function add_to_cart(string $spec, array &$c): void
{
  $parts = explode(':', $spec);
  $id = (int)$parts[0];
  $p = product_get($id);
  if (!$p || empty($p['is_active'])) {
    return;
  }
  $sizes = product_sizes($p);
  $ml = isset($parts[1]) ? (int)$parts[1] : $sizes[0]['ml'];
  $ok = false;
  foreach ($sizes as $z) {
    if ($z['ml'] === $ml) {
      $ok = true;
    }
  }
  if (!$ok) {
    $ml = $sizes[0]['ml'];
  }
  $k = $id . ':' . $ml;
  $c[$k] = min(20, ($c[$k] ?? 0) + 1);
}
if (isset($_GET['add'])) {
  $c = cart_get();
  add_to_cart((int)$_GET['add'] . (isset($_GET['ml']) ? ':' . (int)$_GET['ml'] : ''), $c);
  $_SESSION['cart'] = $c;
  // Savatga qo'shilgach foydalanuvchi katalogda qoladi.
  header('Location: menu.php');
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $c = [];
  foreach ((array)($_POST['qty'] ?? []) as $k => $q) {
    if (!preg_match('/^\d+:\d+$/', (string)$k)) {
      continue;
    }
    $q = max(0, min(20, (int)$q));
    if ($q > 0) {
      $c[(string)$k] = $q;
    }
  }
  if (!empty($_POST['add'])) {
    add_to_cart((string)$_POST['add'], $c);
    $_SESSION['cart'] = $c;
    header('Location: order.php');
    exit;
  }
  $_SESSION['cart'] = $c;
  header('Location: ' . ($c ? 'checkout.php' : 'order.php?empty=1'));
  exit;
}
$pageTitle = 'Buyurtma – ' . SHOP_NAME;
$active = 'cart';
list($lines) = cart_lines();
require __DIR__ . '/partials/header.php';
?>
<div class="narrow">
  <div class="steps"><span class="step on">1. Tanlov</span><span class="step">2. Manzil va telefon</span><span class="step">3. Tayyor</span></div>
  <?php if (isset($_GET['empty'])): ?><div class="error-box" style="margin-top:16px">Hech narsa tanlanmadi. Kamida bitta atir tanlang.</div><?php endif; ?>
  <form method="post">
    <button type="submit" tabindex="-1" aria-hidden="true" style="position:absolute;left:-9999px">.</button>
    <?= csrf_field() ?>
    <h3 class="cat-title">Sizning tanlovingiz</h3>
    <?php if ($lines): ?>
      <div class="opt-list">
        <?php foreach ($lines as $l): ?>
          <div class="opt">
            <img src="<?= e(product_img($l['p'])) ?>" alt="">
            <div class="info"><b><?= e(product_title($l['p'])) ?> — <?= e(size_label($l['ml'])) ?></b><small><?= e(format_price($l['price'])) ?></small></div>
            <div class="qty">
              <button type="button" data-d="-1">−</button>
              <input type="number" name="qty[<?= e($l['key']) ?>]" value="<?= (int)$l['qty'] ?>" min="0" max="20" data-price="<?= (float)$l['price'] ?>">
              <button type="button" data-d="1">+</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="hint">Hali hech narsa tanlanmagan. Quyidan hajmni bosib qo‘shing yoki <a href="menu.php" style="color:var(--orange)">katalogga o‘ting →</a></p>
    <?php endif; ?>
    <p class="hint" style="margin:18px 0 0"><a href="menu.php" style="color:var(--orange)">+ Katalogdan yana atir qo‘shish</a></p>
    <div class="order-bar">
      <div><span class="hint">Jami:</span> <b class="price" id="tot">0 soʻm</b></div>
      <div><a class="btn btn-outline" href="menu.php">← Katalog</a> <button class="btn" type="submit">Davom etish →</button></div>
    </div>
  </form>
</div>
<script>
  var inputs = document.querySelectorAll('.qty input');

  function calc() {
    var t = 0;
    inputs.forEach(function(i) {
      t += (+i.value || 0) * (+i.dataset.price);
    });
    document.getElementById('tot').textContent = Math.round(t).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' soʻm';
  }
  document.querySelectorAll('.qty button').forEach(function(b) {
    b.onclick = function() {
      var i = b.parentNode.querySelector('input');
      i.value = Math.max(0, Math.min(20, (+i.value || 0) + (+b.dataset.d)));
      calc();
    };
  });
  inputs.forEach(function(i) {
    i.oninput = calc;
  });
  calc();
</script>
<?php require __DIR__ . '/partials/footer.php'; ?>