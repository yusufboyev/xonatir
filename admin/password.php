<?php
require_once __DIR__ . '/../config/db.php';
require_admin();
$msg = '';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $a = admin_find((string)$_SESSION['admin_name']);
  $cur = (string)($_POST['current'] ?? '');
  $new = (string)($_POST['new'] ?? '');
  if (!$a || !password_verify($cur, $a['password_hash'])) {
    $err = 'Joriy parol xato';
  } elseif (strlen($new) < 8) {
    $err = 'Yangi parol kamida 8 belgidan iborat boʻlsin';
  } else {
    admin_set_password($a['username'], $new);
    $msg = 'Parol almashtirildi';
  }
}
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Parolni almashtirish</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/theme.css?v=2">
  <link rel="stylesheet" href="../assets/admin-color-fix.css">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav"><a href="dashboard.php" class="logo">XON ATIR <span>ADMIN</span></a><a class="btn-logout" href="dashboard.php">← Orqaga</a></div>
  </header>
  <div class="admin-container">
    <form class="form-card" method="post" autocomplete="off">
      <h1>Parolni almashtirish</h1>
      <?php if ($err): ?><div class="error-box"><?= e($err) ?></div><?php endif; ?>
      <?php if ($msg): ?><div class="flash"><?= e($msg) ?></div><?php endif; ?>
      <?= csrf_field() ?>
      <div class="form-group"><label for="c">Joriy parol</label><input type="password" id="c" name="current" required></div>
      <div class="form-group"><label for="n">Yangi parol (kamida 8 belgi)</label><input type="password" id="n" name="new" required></div>
      <button class="btn" type="submit">Saqlash</button>
    </form>
  </div>
  <script src="../assets/admin-notifications.js?v=3"></script>
  <script src="../assets/language.js?v=1"></script>
</body>

</html>