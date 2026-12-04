<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'shop_toggle') {
  csrf_check();
  shop_set_open(!shop_is_open());
  $_SESSION['flash'] = shop_is_open() ? 'Do‘kon OCHILDI — sayt buyurtma qabul qiladi' : 'Do‘kon YOPILDI — sayt buyurtma qabul qilmaydi';
  header('Location: dashboard.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
  csrf_check();
  $id = (int)($_POST['id'] ?? 0);
  $row = product_get($id);
  if ($row && !empty($row['image']) && file_exists(UPLOAD_DIR . $row['image'])) {
    unlink(UPLOAD_DIR . $row['image']);
  }
  product_delete($id);
  $_SESSION['flash'] = 'Mahsulot oʻchirildi';
  header('Location: dashboard.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
  csrf_check();
  $id = (int)($_POST['id'] ?? 0);
  $row = product_get($id);
  if ($row) {
    product_save(['is_active' => empty($row['is_active']) ? 1 : 0], $id);
    $_SESSION['flash'] = empty($row['is_active']) ? 'Mahsulot saytda koʻrsatildi' : 'Mahsulot saytdan yashirildi';
  }
  header('Location: dashboard.php');
  exit;
}

$products = products_all();
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin panel</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/theme.css?v=2">
<link rel="stylesheet" href="../assets/admin-color-fix.css">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav">
      <a href="dashboard.php" class="logo">XON ATIR <span>ADMIN</span></a>
      <div>
        <span class="admin-badge">Salom, <b><?= e($_SESSION['admin_name'] ?? 'admin') ?></b></span>
        &nbsp; <a class="btn-logout" href="../index.php" target="_blank">Sayt</a>
        <a class="btn-logout" href="prices.php">Narxlar</a>
      <a class="btn-logout" href="settings.php">Bosh sahifa rasmi</a>
        <a class="btn-logout" href="orders.php">Buyurtmalar<?php $nn = orders_new_count();
                                                            if ($nn) {
                                                              echo ' <b style="color:var(--yellow)">(' . $nn . ' yangi)</b>';
                                                            } ?></a>
        <a class="btn-logout" href="password.php">Parol</a>
        <a class="btn-logout" href="logout.php">Chiqish</a>
      </div>
    </div>
  </header>
  <div class="admin-container">
    <div class="admin-top">
      <h1>Mahsulotlar (<?= count($products) ?>)</h1>
      <a class="btn" href="product_form.php">+ Yangi mahsulot qo‘shish</a>
    </div>
    <p style="margin:10px 0 0;display:flex;gap:12px;align-items:center;flex-wrap:wrap">
      <span class="shop-pill <?= shop_is_open() ? 'open' : 'closed' ?>"><?= shop_is_open() ? '🟢 Do‘kon ochiq' : '🔴 Do‘kon yopiq' ?></span>
      <form method="post" style="margin:0">
        <?= csrf_field() ?><input type="hidden" name="action" value="shop_toggle">
        <button class="btn-sm <?= shop_is_open() ? 'btn-del' : 'btn-edit' ?>" type="submit"><?= shop_is_open() ? 'Do‘konni YOPISH' : 'Do‘konni OCHISH' ?></button>
      </form>
      <span class="hint">Avtomatik jadval: <?= e(SHOP_ORDER_OPEN) ?>–<?= e(SHOP_ORDER_CLOSE) ?> (bundan tashqari vaqtda ham yopiq)</span>
    </p>
    <?php if ($flash): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Rasm</th>
            <th>Nomi</th>
            <th>Kategoriya</th>
            <th>Narx</th>
            <th>Holat</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><img class="thumb" src="<?= e(product_img($p, '../')) ?>" alt=""></td>
              <td><b data-lang-ignore><?php if (!empty($p['featured'])): ?>⭐ <?php endif; ?><?= e(product_title($p)) ?></b><br><span class="hint"><?= e(short_text($p['description'], 50)) ?></span></td>
              <td><?= e($p['category']) ?></td>
              <td><?= e(sizes_text($p)) ?></td>
              <td>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button type="submit" class="<?= $p['is_active'] ? 'badge-on' : 'badge-off' ?>" style="background:none;border:0;cursor:pointer;font:inherit" title="Bosib oʻzgartiring"><?= $p['is_active'] ? '● Faol (yashirish)' : '● Yashirin (koʻrsatish)' ?></button>
                </form>
              </td>
              <td>
                <div class="actions">
                  <a class="btn-sm btn-edit" href="product_form.php?id=<?= (int)$p['id'] ?>">Tahrirlash</a>
                  <form method="post" onsubmit="return confirm('Rostdan ham oʻchirasizmi?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="btn-sm btn-del" type="submit">O'chirish</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$products): ?><tr>
              <td colspan="6" class="hint">Mahsulot yo'q. «Yangi mahsulot» tugmasini bosing.</td>
            </tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <script src="../assets/admin-notifications.js?v=3"></script>
  <script src="../assets/language.js?v=1"></script>
</body>

</html>