<?php
require_once __DIR__ . '/../config/db.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $act = $_POST['action'] ?? '';
  $id = (int)($_POST['id'] ?? 0);
  if ($act === 'accept') {
    order_set_status($id, 'accepted');
  } elseif ($act === 'send') {
    order_set_status($id, 'delivering');
  } elseif ($act === 'done') {
    order_set_status($id, 'done');
  } elseif ($act === 'delete') {
    order_remove($id);
  } elseif ($act === 'clear_done') {
    orders_clear_done();
  }
  header('Location: orders.php');
  exit;
}
$orders = orders_all();
$rank = ['new' => 0, 'accepted' => 1, 'delivering' => 2, 'done' => 3];
usort($orders, function ($a, $b) use ($rank) {
  return [$rank[$a['status'] ?? 'new'] ?? 0, -$a['id']] <=> [$rank[$b['status'] ?? 'new'] ?? 0, -$b['id']];
});
$cnt = ['new' => 0, 'accepted' => 0, 'delivering' => 0, 'done' => 0];
foreach ($orders as $o) {
  $k = $o['status'] ?? 'new';
  if (isset($cnt[$k])) {
    $cnt[$k]++;
  }
}
$labels = ['new' => '🆕 Yangi', 'accepted' => '👨‍🍳 Qabul qilindi', 'delivering' => '🚚 Dastavkada', 'done' => '✅ Yetkazildi'];
$colors = ['new' => '#ffc933', 'accepted' => '#5ab0ff', 'delivering' => '#c792ff', 'done' => '#5fd38d'];

function act_form(int $id, string $action, string $label, string $class, string $confirm = ''): void
{ ?>
  <form method="post" style="margin:0 0 6px" <?= $confirm ? ' onsubmit="return confirm(\'' . $confirm . '\')"' : '' ?>>
    <?= csrf_field() ?><input type="hidden" name="action" value="<?= $action ?>"><input type="hidden" name="id" value="<?= $id ?>">
    <button class="btn-sm <?= $class ?>" type="submit"><?= $label ?></button>
  </form>
<?php } ?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $cnt['new'] ? '(' . $cnt['new'] . ') ' : '' ?>Buyurtmalar</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/theme.css?v=2">
  <link rel="stylesheet" href="../assets/admin-color-fix.css">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav"><a href="dashboard.php" class="logo">XON ATIR <span>ADMIN</span></a><a class="btn-logout" href="dashboard.php">← Mahsulotlar</a></div>
  </header>
  <div class="admin-container">
    <div class="admin-top">
      <h1>Buyurtmalar</h1>
      <button class="btn btn-outline" id="snd" type="button">🔔 Yangi buyurtma ovozini yoqish</button>
    </div>
    <div id="live" data-new="<?= (int)$cnt['new'] ?>">
      <p style="display:flex;gap:16px;flex-wrap:wrap;margin:0 0 14px">
        <?php foreach ($labels as $k => $l): ?><span style="color:<?= $colors[$k] ?>"><b><?= $l ?>:</b> <?= $cnt[$k] ?></span><?php endforeach; ?>
        <?php if ($cnt['done']): ?>
      <form method="post" style="margin:0" onsubmit="return confirm('Hamma yetkazilgan buyurtmalar oʻchiriladi. Davom etasizmi?')">
        <?= csrf_field() ?><input type="hidden" name="action" value="clear_done">
        <button class="btn-sm btn-del" type="submit">🗑 Yetkazilganlarni tozalash</button>
      </form>
    <?php endif; ?>
    </p>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Vaqt</th>
            <th>Mijoz</th>
            <th>Manzil</th>
            <th>Buyurtma</th>
            <th>Jami</th>
            <th>Holat / amal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): $st = $o['status'] ?? 'new';
            if (!isset($labels[$st])) {
              $st = 'new';
            } ?>
            <tr>
              <td>#<?= (int)$o['id'] ?></td>
              <td><?= e($o['created']) ?></td>
              <td><b><?= e($o['name']) ?></b><br><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $o['phone'])) ?>"><?= e($o['phone']) ?></a></td>
              <td><?= e($o['address']) ?><?php if (!empty($o['note'])): ?><br><span class="hint">Izoh: <?= e($o['note']) ?></span><?php endif; ?></td>
              <td><?php foreach ($o['items'] as $it): ?><span data-lang-ignore><?= e($it['name']) ?></span> — <?= e(size_label((int)($it['ml'] ?? 0))) ?> × <?= (int)$it['qty'] ?><br><?php endforeach; ?></td>
              <td><?= e(format_price($o['total'])) ?></td>
              <td>
                <div style="color:<?= $colors[$st] ?>;font-weight:700;margin-bottom:8px"><?= $labels[$st] ?></div>
                <?php if ($st === 'new'): act_form((int)$o['id'], 'accept', '✅ Qabul qilish', 'btn-edit'); ?>
                <?php elseif ($st === 'accepted'): act_form((int)$o['id'], 'send', '🚚 Dastavkaga chiqarish', 'btn-edit'); ?>
                <?php elseif ($st === 'delivering'): act_form((int)$o['id'], 'done', '✅ Yetkazildi', 'btn-edit'); ?>
                <?php else: act_form((int)$o['id'], 'delete', '🗑 O\'chirish', 'btn-del', 'Buyurtmani oʻchirasizmi?');
                endif; ?>
                <?php if ($st !== 'done'): act_form((int)$o['id'], 'delete', '✖ Bekor qilish', 'btn-del', 'Buyurtma yetkazilmagan. Bekor qilib oʻchirasizmi?');
                endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$orders): ?><tr>
              <td colspan="7" class="hint">Hozircha buyurtma yo'q. Yangi buyurtma kelsa, shu yerda o'zi paydo bo'ladi.</td>
            </tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    </div>
  </div>
  <script>
    // Sahifadagi ro'yxatni yangilash (sahifani qayta yuklamasdan)
    function refresh(html) {
      var nl = new DOMParser().parseFromString(html, 'text/html').getElementById('live');
      if (!nl) return false;
      var n = +nl.dataset.new,
        cur = document.getElementById('live');
      cur.innerHTML = nl.innerHTML;
      cur.dataset.new = n;
      document.title = (n ? '(' + n + ') ' : '') + 'Buyurtmalar';
      return true;
    }
    // Har 8 soniyada yangi buyurtmani tekshiradi
    setInterval(function() {
      fetch('orders.php', {
          cache: 'no-store',
          credentials: 'same-origin'
        })
        .then(function(r) {
          return r.text();
        }).then(refresh).catch(function() {});
    }, 8000);
    // Tugmalar (qabul qilish, yetkazildi, o'chirish) sahifani yangilamasdan ishlaydi — ovoz o'chmaydi
    document.addEventListener('submit', function(e) {
      var f = e.target;
      if (e.defaultPrevented || !f.closest || !f.closest('#live')) return;
      e.preventDefault();
      fetch('orders.php', {
          method: 'POST',
          body: new FormData(f),
          credentials: 'same-origin'
        })
        .then(function(r) {
          return r.text();
        })
        .then(function(t) {
          if (!refresh(t)) location.reload();
        })
        .catch(function() {
          location.reload();
        });
    });
  </script>
  <script src="../assets/admin-notifications.js?v=3"></script>
  <script src="../assets/language.js?v=1"></script>
</body>

</html>