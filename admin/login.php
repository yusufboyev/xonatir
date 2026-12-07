<?php
require_once __DIR__ . '/../config/db.php';
if (is_admin()) {
  header('Location: dashboard.php');
  exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $username = trim($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');
  $admin = admin_find($username);
  if ($admin && password_verify($password, $admin['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['username'];
    $_SESSION['admin_name'] = $admin['username'];
    header('Location: dashboard.php');
    exit;
  }
  $error = 'Login yoki parol xato!';
}
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin kirish</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/theme.css?v=2">
  <link rel="stylesheet" href="../assets/admin-color-fix.css">
</head>

<body class="admin-body">
  <div class="login-wrap">
    <form class="login-card" method="post" autocomplete="off">
      <h1><img class="logo-img" src="../assets/img/logo-wide.png" alt="Xon Atir Parfum" style="margin:0 auto;height:64px"></h1>
      <p class="sub">Admin panelga kirish</p>
      <?php if ($error): ?><div class="error-box"><?= e($error) ?></div><?php endif; ?>
      <?= csrf_field() ?>
      <div class="form-group"><label for="u">Login</label><input type="text" id="u" name="username" required autofocus></div>
      <div class="form-group"><label for="p">Parol</label><input type="password" id="p" name="password" required></div>
      <button class="btn" type="submit" style="width:100%">Kirish</button>
      <p class="hint" style="text-align:center;margin-top:14px"><a href="../index.php">← Saytga qaytish</a></p>
    </form>
  </div>
  <script src="../assets/language.js?v=1"></script>
</body>

</html>