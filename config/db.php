<?php
// config/db.php - ma'lumotlar data/store.php faylida saqlanadi (drayver kerak emas).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Tashkent'); // O'zbekiston vaqti (hostingda ham to'g'ri bo'lishi uchun)

define('STORE_FILE', __DIR__ . '/../data/store.php');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('STORE_GUARD', "<?php http_response_code(404); exit; ?>\n"); // fayl brauzerda ochilmasin

// ===== Sayt ma'lumotlari (shu yerda o'zgartiring) =====
define('SHOP_NAME', 'XON ATIR');
define('SHOP_PHONE', '+998 95 795 46 46');
define('SHOP_PHONE2', '+998 97 457 46 46');
define('SHOP_TELEGRAM', 'https://t.me/xonatir');
define('SHOP_INSTAGRAM', 'https://www.instagram.com/xonatir');
define('SHOP_ADDRESS', 'Xorazm, Xonqa sh., Sud ro‘parasi (eski kinoteatr yonida)');
define('SHOP_ORDER_OPEN', '09:00');   // buyurtma qabul qilish boshlanadi
define('SHOP_ORDER_CLOSE', '23:00');  // shundan keyin buyurtma qabul qilinmaydi

// ===== Ma'lumotlar ombori =====
function seed_rows(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = require __DIR__ . '/seed.php';
    }
    return $cache;
}

function seed_products(): array
{
    $products = [];
    $id = 0;
    foreach (seed_rows() as $r) {
        $id++;
        list($brand, $name, $category, $price, $top, $heart, $base) = $r;
        $summary = implode(', ', array_slice(array_merge($heart, $base), 0, 3));
        $products[] = [
            'id' => $id,
            'brand' => $brand,
            'name' => $name,
            'description' => ($brand !== '' ? $brand . ' ' : '') . $name . ' — ' . $summary . ' notalari.',
            'price' => $price,
            'category' => $category,
            'image' => '',
            'is_active' => 1,
            'notes' => ['top' => $top, 'heart' => $heart, 'base' => $base],
        ];
    }
    return $products;
}

function store_default(): array
{
    $products = seed_products();
    return [
        'next_id' => count($products) + 1,
        'products' => $products,
        // Dastlabki admin: login = admin, parol = admin1234
        'admins' => [['username' => 'admin', 'password_hash' => password_hash('admin1234', PASSWORD_DEFAULT)]],
    ];
}

function store_save(array $data): void
{
    $dir = dirname(STORE_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if (@file_put_contents(STORE_FILE, STORE_GUARD . $json, LOCK_EX) === false) {
        http_response_code(500);
        exit('data/ papkasiga yozib boʻlmadi. Papkaga yozish huquqini bering.');
    }
}

function store_load(): array
{
    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0777, true);
    }
    if (!is_file(STORE_FILE)) {
        $d = store_default();
        store_save($d);
        return $d;
    }
    $raw = (string)file_get_contents(STORE_FILE);
    $data = json_decode(substr($raw, strlen(STORE_GUARD)), true);
    if (!is_array($data) || !isset($data['products'], $data['admins'])) {
        http_response_code(500);
        exit('data/store.php buzilgan. Faylni oʻchirsangiz, sayt qaytadan yaratadi.');
    }
    return $data;
}

function products_all(bool $onlyActive = false): array
{
    $list = store_load()['products'];
    if ($onlyActive) {
        $list = array_values(array_filter($list, function ($p) {
            return !empty($p['is_active']);
        }));
        usort($list, function ($a, $b) {
            return [$a['category'], $a['name']] <=> [$b['category'], $b['name']];
        });
    } else {
        usort($list, function ($a, $b) {
            return $b['id'] <=> $a['id'];
        });
    }
    return $list;
}

function product_get(int $id): ?array
{
    foreach (store_load()['products'] as $p) {
        if ((int)$p['id'] === $id) {
            return $p;
        }
    }
    return null;
}

function product_save(array $row, int $id = 0): int
{
    $data = store_load();
    if ($id > 0) {
        foreach ($data['products'] as $i => $p) {
            if ((int)$p['id'] === $id) {
                $data['products'][$i] = array_merge($p, $row, ['id' => $id]);
            }
        }
    } else {
        $id = (int)$data['next_id'];
        $data['next_id'] = $id + 1;
        $data['products'][] = array_merge($row, ['id' => $id]);
    }
    store_save($data);
    return $id;
}

function product_delete(int $id): void
{
    $data = store_load();
    $data['products'] = array_values(array_filter($data['products'], function ($p) use ($id) {
        return (int)$p['id'] !== $id;
    }));
    store_save($data);
}

function admin_find(string $username): ?array
{
    foreach (store_load()['admins'] as $a) {
        if ($a['username'] === $username) {
            return $a;
        }
    }
    return null;
}

function admin_set_password(string $username, string $new): void
{
    $data = store_load();
    foreach ($data['admins'] as $i => $a) {
        if ($a['username'] === $username) {
            $data['admins'][$i]['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
        }
    }
    store_save($data);
}

// ===== Yordamchi funksiyalar =====
function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function format_price($price): string
{
    return number_format((float)$price, 0, ',', ' ') . ' soʻm';
}

function short_text($text, int $len = 60): string
{
    $text = (string)$text;
    return str_len($text) > $len ? str_cut($text, $len - 3) . '...' : $text;
}

// ===== CSRF himoya =====
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Sessiya muddati tugadi. Sahifani yangilab, qayta urinib koʻring.');
    }
}

// ===== Rasm: yuklangan bo'lsa shu, bo'lmasa kategoriya bo'yicha standart rasm =====
function product_img(array $p, string $prefix = ''): string
{
    if (!empty($p['image']) && file_exists(UPLOAD_DIR . $p['image'])) {
        return $prefix . 'uploads/' . rawurlencode($p['image']);
    }
    $cat = mb_strtolower_safe((string)($p['category'] ?? ''));
    $n = strpos($cat, 'ayol') !== false ? 'women' : (strpos($cat, 'erkak') !== false ? 'men' : 'unisex');
    return $prefix . 'assets/img/' . $n . '.svg';
}

// ===== Savat va buyurtmalar =====
function cart_get(): array
{
    return $_SESSION['cart'] ?? [];
}
function cart_count(): int
{
    return (int)array_sum(cart_get());
}
function cart_lines(): array
{
    $lines = [];
    $total = 0;
    foreach (cart_get() as $key => $q) {
        $parts = explode(':', (string)$key);
        $p = product_get((int)$parts[0]);
        $ml = (int)($parts[1] ?? 0);
        if (!$p || empty($p['is_active']) || $q <= 0) {
            continue;
        }
        $price = null;
        foreach (product_sizes($p) as $sz) {
            if ($sz['ml'] === $ml) {
                $price = $sz['price'];
            }
        }
        if ($price === null) {
            continue;
        }
        $lines[] = ['p' => $p, 'ml' => $ml, 'price' => $price, 'qty' => (int)$q, 'key' => (string)$key];
        $total += $price * $q;
    }
    return [$lines, $total];
}
function orders_all(): array
{
    return array_reverse(store_load()['orders'] ?? []);
}
function order_add(array $order): int
{
    $d = store_load();
    $d['orders'] = $d['orders'] ?? [];
    $id = (int)($d['next_order_id'] ?? 1);
    $d['next_order_id'] = $id + 1;
    $order['id'] = $id;
    $d['orders'][] = $order;
    store_save($d);
    return $id;
}
function order_set_status(int $id, string $status): void
{
    $d = store_load();
    foreach (($d['orders'] ?? []) as $i => $o) {
        if ((int)$o['id'] === $id) {
            $d['orders'][$i]['status'] = $status;
        }
    }
    store_save($d);
}

// ===== Matn funksiyalari (mbstring yoqilmagan bo'lsa ham ishlaydi) =====
function str_len(string $s): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($s, 'UTF-8');
    }
    return (int)preg_match_all('/./us', $s);
}
function str_cut(string $s, int $len): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($s, 0, $len, 'UTF-8');
    }
    return preg_match('/^.{0,' . max(0, $len) . '}/us', $s, $m) ? $m[0] : '';
}

function orders_clear_done(): void
{
    $d = store_load();
    $d['orders'] = array_values(array_filter($d['orders'] ?? [], function ($o) {
        return ($o['status'] ?? 'new') !== 'done';
    }));
    store_save($d);
}

// ===== Sozlamalar (bosh sahifa rasmi) =====
function setting_get(string $key, $default = '')
{
    return store_load()['settings'][$key] ?? $default;
}
function setting_set(string $key, $value): void
{
    $d = store_load();
    $d['settings'] = $d['settings'] ?? [];
    $d['settings'][$key] = $value;
    store_save($d);
}
function telegram_send_text(string $text): array
{
    $token = trim((string)setting_get('telegram_bot_token', ''));
    $chatId = trim((string)setting_get('telegram_chat_id', ''));
    if ($token === '' || $chatId === '') {
        return ['ok' => false, 'error' => 'Telegram sozlamalari mavjud emas'];
    }
    if (!preg_match('/^\d{6,12}:[A-Za-z0-9_-]{20,}$/', $token)) {
        return ['ok' => false, 'error' => 'Telegram bot token formati noto‘g‘ri'];
    }

    $endpoint = 'https://api.telegram.org/bot' . $token . '/sendMessage';
    $payload = http_build_query([
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => '1',
    ]);
    $body = '';
    $httpCode = 0;
    $transportError = '';

    if (function_exists('curl_init')) {
        $ch = curl_init($endpoint);
        if ($ch === false) {
            $transportError = 'cURL ishga tushmadi';
        } else {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $response = curl_exec($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($response === false) {
                $transportError = (string)curl_error($ch);
            } else {
                $body = (string)$response;
            }
        }
    } else {
        if (ini_get('allow_url_fopen') !== '1') {
            return ['ok' => false, 'error' => 'HTTP 0: bu PHP muhitida allow_url_fopen o‘chiq; hosting sozlamasida yoqing yoki PHP cURL kengaytmasini yoqing.'];
        }
        if (!extension_loaded('openssl') || !in_array('https', stream_get_wrappers(), true)) {
            return ['ok' => false, 'error' => 'HTTP 0: PHP HTTPS uchun OpenSSL/https oqimi yoqilmagan; hostingda OpenSSL va cURL kengaytmalarini yoqing.'];
        }
        $warning = '';
        set_error_handler(function ($severity, $message) use (&$warning) {
            $warning = (string)$message;
            return true;
        });
        try {
            $response = file_get_contents($endpoint, false, stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'content' => $payload,
                    'timeout' => 15,
                    'ignore_errors' => true,
                ],
                'ssl' => [
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                ],
            ]));
        } finally {
            restore_error_handler();
        }
        if ($response === false) {
            $transportError = $warning ?: 'PHP HTTPS stream so‘rovni bajara olmadi';
        } else {
            $body = (string)$response;
        }
        $responseHeaders = $http_response_header ?? [];
        if (!$responseHeaders && function_exists('http_get_last_response_headers')) {
            $responseHeaders = http_get_last_response_headers();
        }
        foreach (is_array($responseHeaders) ? $responseHeaders : [] as $line) {
            if (preg_match('/^HTTP\/\S+\s+([0-9]{3})\b/i', $line, $match)) {
                $httpCode = (int)$match[1];
            }
        }
    }

    $result = json_decode($body, true);
    if (($result['ok'] ?? false) === true) {
        return ['ok' => true, 'error' => ''];
    }
    if ($transportError !== '') {
        $transportError = str_replace(
            [$token, rawurlencode($token)],
            '[bot token yashirildi]',
            $transportError
        );
    }
    $apiError = (string)($result['description'] ?? ($transportError ?: 'Telegram javob bermadi'));
    return ['ok' => false, 'error' => 'HTTP ' . $httpCode . ': ' . $apiError];
}

function telegram_send_order(array $order): array
{
    $lines = [];
    foreach (($order['items'] ?? []) as $item) {
        $lines[] = '• ' . e((string)($item['name'] ?? ''))
            . ' — ' . e(size_label((int)($item['ml'] ?? 0))) . ' × ' . (int)($item['qty'] ?? 1)
            . ' — ' . format_price((float)($item['price'] ?? 0) * (int)($item['qty'] ?? 1));
    }

    $text = "<b>Yangi buyurtma #" . (int)($order['id'] ?? 0) . "</b>\n"
        . "\n<b>Mijoz:</b> " . e((string)($order['name'] ?? ''))
        . "\n<b>Telefon:</b> " . e((string)($order['phone'] ?? ''))
        . "\n<b>Manzil:</b> " . e((string)($order['address'] ?? ''))
        . (($order['note'] ?? '') !== '' ? "\n<b>Izoh:</b> " . e((string)$order['note']) : '')
        . "\n\n<b>Mahsulotlar:</b>\n" . implode("\n", $lines)
        . "\n\n<b>Jami:</b> " . format_price((float)($order['total'] ?? 0))
        . "\n<b>Vaqt:</b> " . (string)($order['created'] ?? '');

    return telegram_send_text($text);
}
function hero_img(): string
{
    $f = (string)setting_get('hero_image', '');
    if ($f !== '' && file_exists(UPLOAD_DIR . $f)) {
        return 'uploads/' . rawurlencode($f);
    }
    return 'assets/img/hero.svg';
}





// ===== Buyurtma jarayoni: yangi -> qabul qilindi -> yetkazildi -> o'chirish =====
function orders_new_count(): int
{
    $n = 0;
    foreach (store_load()['orders'] ?? [] as $o) {
        if (($o['status'] ?? 'new') === 'new') {
            $n++;
        }
    }
    return $n;
}
function order_remove(int $id): void
{
    $d = store_load();
    $d['orders'] = array_values(array_filter($d['orders'] ?? [], function ($o) use ($id) {
        return (int)$o['id'] !== $id;
    }));
    store_save($d);
}

function mb_strtolower_safe(string $s): string
{
    return function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s);
}

// ===== Hajmlar (ml) va narxlar =====
function product_sizes(array $p): array
{
    $out = [];
    foreach (($p['sizes'] ?? []) as $z) {
        $ml = (int)($z['ml'] ?? 0);
        $pr = (float)($z['price'] ?? 0);
        if ($ml >= 0 && $pr > 0) {
            $out[$ml] = ['ml' => $ml, 'price' => $pr];
        }
    }
    ksort($out);
    if (!$out) {
        $out[0] = ['ml' => 0, 'price' => (float)($p['price'] ?? 0)];
    }
    return array_values($out);
}
function size_label(int $ml): string
{
    return $ml > 0 ? $ml . ' ml' : 'dona';
}
function sizes_text(array $p): string
{
    $t = [];
    foreach (product_sizes($p) as $z) {
        $t[] = size_label($z['ml']) . ': ' . number_format($z['price'], 0, ',', ' ');
    }
    return implode(' · ', $t);
}

function product_title(array $p): string
{
    return trim((string)($p['brand'] ?? '') . ' ' . (string)($p['name'] ?? ''));
}

// ===== Buyurtma qabul qilish vaqti =====
function time_in_window(): bool
{
    $now = date('H:i');
    $o = SHOP_ORDER_OPEN;
    $c = SHOP_ORDER_CLOSE;
    return $o <= $c ? ($now >= $o && $now < $c) : ($now >= $o || $now < $c);
}
function shop_is_open(): bool
{
    return (string)setting_get('shop_open', '1') === '1';
}
function shop_set_open(bool $open): void
{
    setting_set('shop_open', $open ? '1' : '0');
}
function orders_open(): bool
{
    return shop_is_open() && time_in_window();
}
function orders_hours_text(): string
{
    return 'Buyurtmalar har kuni ' . SHOP_ORDER_OPEN . ' dan ' . SHOP_ORDER_CLOSE . ' gacha qabul qilinadi.';
}
function closed_page(): void
{
    $pageTitle = 'Buyurtma – ' . SHOP_NAME;
    $active = 'cart';
    $manually = !shop_is_open();
    require __DIR__ . '/../partials/header.php';
    echo '<div class="narrow"><div class="success" style="margin-top:24px"><div style="font-size:3rem">' . ($manually ? '🔴' : '🌙') . '</div>'
        . '<h2>' . ($manually ? 'Do‘kon hozircha vaqtinchalik yopiq' : 'Hozir buyurtma qabul qilinmaydi') . '</h2>'
        . '<p class="hint" style="font-size:1rem;margin:8px 0 20px">' . ($manually ? 'Kuting, tez orada ochilamiz! 🍔' : e(orders_hours_text()) . ' Katalogni ko‘rib chiqing, ertaga buyurtma bering.') . '</p>'
        . '<a class="btn" href="menu.php">Katalogni ko‘rish</a></div></div>';
    require __DIR__ . '/../partials/footer.php';
}

// ===== Bosh sahifa: eng ko'p sotilgan va mashhur (admin belgilagan) atirlar =====
function best_selling_titles(): array
{
    $counts = [];
    foreach (store_load()['orders'] ?? [] as $o) {
        foreach ($o['items'] ?? [] as $it) {
            $t = (string)($it['name'] ?? '');
            if ($t !== '') {
                $counts[$t] = ($counts[$t] ?? 0) + (int)($it['qty'] ?? 0);
            }
        }
    }
    arsort($counts);
    return $counts;
}

function home_products(int $limit = 6): array
{
    $active = products_all(true);
    $sold = best_selling_titles();
    $score = function (array $p) use ($sold) {
        return (!empty($p['featured']) ? 1000000 : 0) + ($sold[product_title($p)] ?? 0);
    };
    usort($active, function ($a, $b) use ($score) {
        return $score($b) <=> $score($a);
    });
    return array_slice($active, 0, $limit);
}

// ===== Bosh sahifadagi 3D ko'rgazma uchun kategoriya rangi =====
function category_hue(string $category): string
{
    $c = mb_strtolower_safe($category);
    if (strpos($c, 'ayol') !== false) {
        return 'women';
    }
    if (strpos($c, 'erkak') !== false) {
        return 'men';
    }
    return 'unisex';
}

function hero_picks_data(array $picks): array
{
    $out = [];
    foreach ($picks as $p) {
        $sz = product_sizes($p)[0];
        $hasPhoto = !empty($p['image']) && file_exists(UPLOAD_DIR . $p['image']);
        $out[] = [
            'id' => (int)$p['id'],
            'title' => product_title($p),
            'brand' => (string)($p['brand'] ?? ''),
            'name' => (string)$p['name'],
            'hue' => category_hue($p['category'] ?? ''),
            'color' => !empty($p['color']) ? (string)$p['color'] : null,
            'hasPhoto' => $hasPhoto,
            'featured' => !empty($p['featured']),
            'price' => format_price($sz['price']),
            'ml' => (int)$sz['ml'],
            'sizeLabel' => size_label($sz['ml']),
            'href' => 'order.php?add=' . (int)$p['id'] . '&ml=' . (int)$sz['ml'],
            'img' => product_img($p),
        ];
    }
    return $out;
}
