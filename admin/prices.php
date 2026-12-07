<?php
require_once __DIR__ . '/../config/db.php';
require_admin();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $mls = [];
  foreach (explode(',', (string)($_POST['sizes'] ?? '')) as $m) {
    $m = (int)preg_replace('/\D/', '', $m);
    if ($m > 0) {
      $mls[$m] = $m;
    }
  }
  ksort($mls);
  $mls = array_values($mls);
  $d = store_load();
  $n = 0;
  if ($mls) {
    foreach ($d['products'] as $i => $p) {
      $per = (int)preg_replace('/\D/', '', (string)($_POST['pm'][$p['id']] ?? ''));
      if ($per > 0) {
        $sizes = [];
        foreach ($mls as $ml) {
          $sizes[] = ['ml' => $ml, 'price' => $ml * $per];
        }
        $d['products'][$i]['sizes'] = $sizes;
        $d['products'][$i]['price'] = $sizes[0]['price'];
        $n++;
      }
    }
    store_save($d);
    $msg = $n . ' ta atir narxi yangilandi';
  } else {
    $msg = 'Hajmlarni yozing (masalan: 3, 5, 10)';
  }
}
$products = products_all();
usort($products, function ($a, $b) {
  return strcmp(product_title($a), product_title($b));
});
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Narxlar (1 ml bo'yicha)</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/theme.css?v=2">
  <link rel="stylesheet" href="../assets/admin-color-fix.css">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav"><a href="dashboard.php" class="logo">XON ATIR <span>ADMIN</span></a><a class="btn-logout" href="dashboard.php">← Orqaga</a></div>
  </header>
  <div class="admin-container">
    <form method="post" autocomplete="off">
      <?= csrf_field() ?>
      <div class="admin-top">
        <h1>Narxlar (1 ml bo‘yicha)</h1><button class="btn" type="submit">Saqlash</button>
      </div>
      <?php if ($msg): ?><div class="flash"><?= e($msg) ?></div><?php endif; ?>
      <p class="hint" style="margin-bottom:12px">Har bir mahsulot uchun <b>1 ml narxini</b> kiriting; saqlaganda hajmlar narxi o‘zi hisoblanadi.</p>
      <div class="permlrow" style="flex-wrap:wrap">
        <input type="text" name="sizes" value="3, 5, 10, 15, 20" placeholder="Hajmlar (ml), vergul bilan">
        <input type="text" inputmode="numeric" id="all" placeholder="Hammasiga bir xil 1 ml narxi">
        <button type="button" class="btn btn-outline" id="fill">Bo‘shlariga qo‘yish</button>
      </div>
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Atir</th>
              <th>Kategoriya</th>
              <th>Hozirgi narxlar</th>
              <th>1 ml narxi (so‘m)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $p): $z = product_sizes($p);
              $cur = ($z[0]['ml'] > 0) ? (int)round($z[0]['price'] / $z[0]['ml']) : ''; ?>
              <tr>
                <td><b><?= e(product_title($p)) ?></b></td>
                <td><?= e($p['category']) ?></td>
                <td><span class="hint"><?= e(sizes_text($p)) ?></span></td>
                <td><input type="text" inputmode="numeric" class="pm" name="pm[<?= (int)$p['id'] ?>]" value="<?= e($cur) ?>" style="max-width:150px"></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </form>
  </div>
  <script>
    document.getElementById('fill').onclick = function() {
      var v = document.getElementById('all').value.replace(/\D/g, '');
      if (!v) {
        alert('Avval narxni yozing');
        return;
      }
      document.querySelectorAll('.pm').forEach(function(i) {
        if (!i.value) i.value = v;
      });
    };
  </script>
  <script src="../assets/admin-notifications.js?v=3"></script>
  <script src="../assets/language.js?v=1"></script>
</body>

</html>