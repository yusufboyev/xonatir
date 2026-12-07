<?php
require_once __DIR__ . '/config/db.php';
$confirmationToken = (string)($_GET['done'] ?? '');
$confirmation = $_SESSION['order_confirmation'] ?? null;
if (
    !is_array($confirmation)
    || $confirmationToken === ''
    || !isset($confirmation['token'])
    || !hash_equals((string) $confirmation['token'], $confirmationToken)
) {
    $confirmation = null;
}
if (!$confirmation && !orders_open()) {
    closed_page();
    exit;
}

[$lines, $total] = cart_lines();
$done = (int) ($confirmation['order_id'] ?? 0);
$errors = [];
$telegramFailed = !empty($confirmation['telegram_failed']);
$f = ['name' => '', 'phone' => '', 'address' => '', 'note' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $lines) {
    csrf_check();

    foreach (array_keys($f) as $key) {
        $f[$key] = str_cut(trim((string) ($_POST[$key] ?? '')), 300);
    }

    $digits = preg_replace('/\D/', '', $f['phone']);
    if ($f['name'] === '') {
        $errors[] = 'Ismingizni yozing';
    }
    if (strlen($digits) < 9 || strlen($digits) > 15) {
        $errors[] = 'Telefon raqamini toʻgʻri yozing';
    }
    if (str_len($f['address']) < 5) {
        $errors[] = 'Yetkazish manzilini yozing';
    }

    if (!$errors) {
        $items = [];
        foreach ($lines as $line) {
            $items[] = [
                'name' => product_title($line['p']),
                'ml' => $line['ml'],
                'price' => $line['price'],
                'qty' => $line['qty'],
            ];
        }

        $order = [
            'name' => $f['name'],
            'phone' => $f['phone'],
            'address' => $f['address'],
            'note' => $f['note'],
            'items' => $items,
            'total' => $total,
            'created' => date('Y-m-d H:i'),
            'status' => 'new',
        ];
        $done = order_add($order);

        if ($done) {
            $order['id'] = $done;
            $telegram = telegram_send_order($order);
            $telegramFailed = empty($telegram['ok']);
        }

        $_SESSION['cart'] = [];
        if ($done) {
            $confirmation = [
                'token' => bin2hex(random_bytes(16)),
                'order_id' => $done,
                'telegram_failed' => $telegramFailed,
            ];
            $_SESSION['order_confirmation'] = $confirmation;
            header('Location: checkout.php?done=' . $confirmation['token'], true, 303);
            exit;
        }
    }
}

if (!$done && !$lines) {
    header('Location: order.php');
    exit;
}

$pageTitle = 'Buyurtmani tasdiqlash – ' . SHOP_NAME;
$active = 'cart';
require __DIR__ . '/partials/header.php';
?>
<div class="narrow">
    <?php if ($done): ?>
        <div class="steps"><span class="step">1. Tanlov</span><span class="step">2. Manzil va telefon</span><span class="step on">3. Tayyor</span></div>
        <div class="success" style="margin-top:20px">
            <div style="font-size:3rem">✅</div>
            <h2>Buyurtmangiz qabul qilindi!</h2>
            <p class="hint" style="font-size:1rem;margin:8px 0 20px">Buyurtma raqami: <b>#<?= (int)$done ?></b>. Xodimimiz tez orada telefon orqali siz bilan bogʻlanadi.</p>
            <?php if ($telegramFailed): ?><p class="hint" style="font-size:.9rem;margin:8px 0 20px">Buyurtma saqlandi, lekin Telegram bildirishnomasi yuborilmadi. Iltimos, do‘kon bilan telefon orqali bog‘laning.</p><?php endif; ?>
            <a class="btn" href="menu.php">Katalogga qaytish</a>
        </div>
    <?php else: ?>
        <div class="steps"><span class="step">1. Tanlov</span><span class="step on">2. Manzil va telefon</span><span class="step">3. Tayyor</span></div>
        <h3 class="cat-title">Buyurtmangiz</h3>
        <?php foreach ($lines as $l): ?>
            <div class="sum-row"><span><?= e(product_title($l['p'])) ?> — <?= e(size_label($l['ml'])) ?> × <?= (int)$l['qty'] ?></span><span><?= e(format_price($l['price'] * $l['qty'])) ?></span></div>
        <?php endforeach; ?>
        <div class="sum-row"><b>Jami</b><b class="price"><?= e(format_price($total)) ?></b></div>
        <p style="margin:8px 0 0"><a href="order.php" style="color:var(--orange)">← Tanlovni o'zgartirish</a></p>

        <h3 class="cat-title">Qayerga yetkazamiz?</h3>
        <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form method="post" class="form-card" style="max-width:none">
            <?= csrf_field() ?>
            <div class="form-group"><label for="nm">Ismingiz</label><input type="text" id="nm" name="name" value="<?= e($f['name']) ?>" required></div>
            <div class="form-group"><label for="ph">Telefon raqamingiz</label><input type="text" inputmode="tel" id="ph" name="phone" placeholder="+998 90 123 45 67" value="<?= e($f['phone']) ?>" required></div>
            <div class="form-group"><label for="ad">Manzil (O‘zbekiston bo‘ylab yetkazamiz)</label><textarea id="ad" name="address" placeholder="Viloyat, shahar yoki tuman, ko'cha, uy, mo'ljal" required><?= e($f['address']) ?></textarea></div>
            <div class="form-group"><label for="nt">Izoh (ixtiyoriy)</label><input type="text" id="nt" name="note" value="<?= e($f['note']) ?>"></div>
            <div class="form-actions"><button class="btn" type="submit">Buyurtmani tasdiqlash</button></div>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>