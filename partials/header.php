<?php
$nav = ['index.php' => ['home', 'Bosh sahifa'], 'menu.php' => ['menu', 'Katalog'], 'about.php' => ['about', 'Biz haqimizda'], 'contact.php' => ['contact', 'Aloqa']];
$cartN = cart_count();
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? SHOP_NAME) ?></title>
  <link rel="icon" href="assets/img/logo-sm.jpg">
  <meta name="theme-color" content="#0b1c38">
  <link rel="stylesheet" href="assets/style.css?v=20261202e">
  <link rel="stylesheet" href="assets/theme.css?v=20261204a">
  <link rel="stylesheet" href="assets/site.css?v=20261202e">
  <link rel="stylesheet" href="assets/language.css?v=20261202e">
  <link rel="stylesheet" href="assets/palette.css?v=20261204">
  <link rel="stylesheet" href="assets/xonatir-polish.css?v=20261204k">
  <noscript>
    <style>
      #pre {
        display: none
      }

      .rv {
        opacity: 1;
        transform: none
      }
    </style>
  </noscript>
</head>

<body>
  <div id="pre"><img src="assets/img/logo-wide.png" alt=""></div>
  <div id="prog"></div>
  <div id="glow"></div>
  <header class="site-header">
    <div class="container nav" style="max-width:1100px">
      <a href="index.php" class="logo"><img class="logo-img" src="assets/img/logo-wide.png" alt="Xon Atir Parfum"></a>
      <button class="nav-toggle" aria-label="Menyu">☰</button>
      <ul class="nav-links">
        <?php foreach ($nav as $href => $n): ?>
          <li><a href="<?= $href ?>" class="<?= ($active ?? '') === $n[0] ? 'active' : '' ?>"><?= $n[1] ?></a></li>
        <?php endforeach; ?>
        <li><a href="order.php" class="cart-link">🛒 Savat (<?= $cartN ?>)</a></li>
      </ul>
    </div>
  </header>
  <?php if (!shop_is_open()): ?>
    <div class="closed-bar">🔴 Do‘kon hozircha vaqtinchalik yopiq — buyurtma qabul qilinmaydi. Kuting, tez orada ochilamiz!</div>
  <?php elseif (!time_in_window()): ?>
    <div class="closed-bar">🌙 Hozir buyurtma qabul qilinmaydi. <?= e(orders_hours_text()) ?></div>
  <?php endif; ?>