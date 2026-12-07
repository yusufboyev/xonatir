<?php
require_once __DIR__ . '/../config/db.php';
require_admin();
$errors = [];
$msg = '';
$cur = (string)setting_get('hero_image', '');
$telegramToken = (string)setting_get('telegram_bot_token', '');
$telegramChatId = (string)setting_get('telegram_chat_id', '');
$telegramTokenConfigured = $telegramToken !== '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['save_telegram'])) {
        $newTelegramToken = trim((string)($_POST['telegram_bot_token'] ?? ''));
        if ($newTelegramToken === '' && $telegramTokenConfigured) {
            $newTelegramToken = $telegramToken;
        }
        $telegramChatId = trim((string)($_POST['telegram_chat_id'] ?? ''));
        if ($newTelegramToken === '' || $telegramChatId === '') {
            $errors[] = 'Bot token va Chat ID to‘liq kiritilsin';
        } elseif (!preg_match('/^\d{6,12}:[A-Za-z0-9_-]{20,}$/', $newTelegramToken)) {
            $errors[] = 'Telegram bot token formati noto‘g‘ri';
        } elseif (!preg_match('/^-?\d{1,20}$/', $telegramChatId)) {
            $errors[] = 'Chat ID faqat raqam va mumkin bo‘lsa minus belgidan iborat bo‘lsin';
        } else {
            setting_set('telegram_bot_token', $newTelegramToken);
            setting_set('telegram_chat_id', $telegramChatId);
            $telegramToken = $newTelegramToken;
            $telegramTokenConfigured = true;
            $msg = 'Telegram sozlamalari saqlandi';
        }
    } elseif (isset($_POST['test_telegram'])) {
        $test = telegram_send_text('✅ XON ATIR: Telegram ulanish sinovi muvaffaqiyatli.');
        if ($test['ok']) {
            $msg = 'Telegram test xabari yuborildi';
        } else {
            $errors[] = 'Telegramga ulanib bo‘lmadi: ' . $test['error'];
        }
    } elseif (isset($_POST['remove']) && $cur !== '') {
        if (file_exists(UPLOAD_DIR . $cur)) unlink(UPLOAD_DIR . $cur);
        setting_set('hero_image', '');
        $cur = '';
        $msg = 'Standart rasm qaytarildi';
    } elseif (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            $errors[] = 'Rasm formati notoʻgʻri (faqat jpg, png, webp, gif)';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Rasm hajmi 5 MB dan katta boʻlmasligi kerak';
        } elseif (!@getimagesize($_FILES['image']['tmp_name'])) {
            $errors[] = 'Yuklangan fayl rasm emas';
        } else {
            $new = 'hero_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $new)) {
                if ($cur !== '' && file_exists(UPLOAD_DIR . $cur)) unlink(UPLOAD_DIR . $cur);
                setting_set('hero_image', $new);
                $cur = $new;
                $msg = 'Bosh sahifa rasmi almashtirildi';
            } else {
                $errors[] = 'Rasm yuklanmadi - uploads/ papkasini tekshiring';
            }
        }
    } else {
        $errors[] = 'Avval rasm tanlang';
    }
}
?>
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bosh sahifa rasmi</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/theme.css?v=2">
    <link rel="stylesheet" href="../assets/admin-color-fix.css">
</head>

<body class="admin-body">
    <header class="admin-header">
        <div class="nav"><a href="dashboard.php" class="logo">XON ATIR <span>ADMIN</span></a><a class="btn-logout" href="dashboard.php">← Orqaga</a></div>
    </header>
    <div class="admin-container">
        <form class="form-card" method="post" enctype="multipart/form-data">
            <h1>Bosh sahifa rasmi</h1>
            <p class="hint" style="margin-bottom:12px">Rasm yuklamasangiz, bosh sahifada eng mashhur atirlar <b>interaktiv 3D ko‘rinishda</b> chiqadi — uni sichqoncha/barmoq bilan aylantirish mumkin. Rasm yuklasangiz, shu 3D o‘rniga o‘sha rasm chiqadi.</p>
            <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
            <?php if ($msg): ?><div class="flash"><?= e($msg) ?></div><?php endif; ?>
            <?= csrf_field() ?>
            <h2 style="margin:28px 0 14px">Telegram buyurtma bildirishnomasi</h2>
            <div class="form-group"><label for="tt">Bot token</label>
                <input type="password" id="tt" name="telegram_bot_token" value="" autocomplete="new-password" placeholder="<?= $telegramTokenConfigured ? 'Yangi tokenni kiriting yoki bo‘sh qoldiring' : 'BotFather bergan token' ?>">
            </div>
            <div class="form-group"><label for="tc">Chat ID</label>
                <input type="text" id="tc" name="telegram_chat_id" value="<?= e($telegramChatId) ?>" autocomplete="off" placeholder="Masalan: 1791942171">
                <div class="hint">Shaxsiy Telegram uchun foydalanuvchi/chat ID; guruh uchun odatda minus bilan boshlanadi.</div>
            </div>
            <p class="hint">Joriy PHP muhiti: cURL <?= extension_loaded('curl') ? 'yoqilgan' : 'o‘chiq' ?>, OpenSSL <?= extension_loaded('openssl') ? 'yoqilgan' : 'o‘chiq' ?>, HTTPS oqimi <?= ini_get('allow_url_fopen') === '1' ? 'yoqilgan' : 'o‘chiq' ?>.</p>
            <div class="form-actions">
                <button class="btn" type="submit" name="save_telegram" value="1">Telegram sozlamasini saqlash</button>
                <button class="btn btn-outline" type="submit" name="test_telegram" value="1" formnovalidate>Test xabar yuborish</button>
            </div>
            <hr style="border:0;border-top:1px solid var(--border);margin:28px 0">
            <div class="current-img"><img src="../<?= e(hero_img()) ?>" alt="" style="width:100%;max-width:320px;border-radius:14px"></div>
            <div class="form-group"><label for="im">Yangi rasm tanlang</label>
                <input type="file" data-max="1200" id="im" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="hint">jpg, png, webp yoki gif — 5 MB gacha. Eng yaxshisi: 5:4 nisbatdagi (masalan 1000×800) rasm.</div>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Almashtirish</button>
                <?php if ($cur !== ''): ?><button class="btn btn-outline" type="submit" name="remove" value="1" formnovalidate>Standart rasmga qaytarish</button><?php endif; ?>
            </div>
        </form>
    </div>
    <script src="../assets/admin.js"></script>
    <script src="../assets/admin-notifications.js?v=3"></script>
    <script src="../assets/language.js?v=1"></script>
</body>

</html>