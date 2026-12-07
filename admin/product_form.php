<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = ['name' => '', 'description' => '', 'price' => '', 'category' => 'Unisex', 'image' => '', 'is_active' => 1, 'featured' => 0, 'color' => ''];
if ($id > 0) {
    $found = product_get($id);
    if (!$found) {
        header('Location: dashboard.php');
        exit;
    }
    $product = $found;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $brand = trim((string)($_POST['brand'] ?? ''));
    $description = trim($_POST['description'] ?? '');
    $categoryChoice = trim((string)($_POST['category'] ?? 'Unisex'));
    $category = $categoryChoice === '__new__'
        ? trim((string)($_POST['new_category'] ?? ''))
        : $categoryChoice;
    $sizes = [];
    foreach ((array)($_POST['ml'] ?? []) as $i => $m) {
        $ml = (int)preg_replace('/\D/', '', (string)$m);
        $pr = (float)preg_replace('/\D/', '', (string)($_POST['sp'][$i] ?? '0'));
        if ($ml > 0 && $pr > 0) {
            $sizes[$ml] = ['ml' => $ml, 'price' => $pr];
        }
    }
    ksort($sizes);
    $sizes = array_values($sizes);
    $price = $sizes ? $sizes[0]['price'] : 0; // ro'yxatlar uchun: eng kichik hajm narxi
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $featured = isset($_POST['featured']) ? 1 : 0;
    $color = isset($_POST['use_color']) ? trim((string)($_POST['color'] ?? '')) : '';
    if ($color !== '' && !preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
        $color = '';
    }
    $image = (string)($product['image'] ?? '');

    if ($name === '') $errors[] = 'Mahsulot nomi kiritilmagan';
    if (!$sizes) $errors[] = 'Kamida bitta hajm va narx kiriting (masalan: 3 ml — 45000)';
    if ($category === '') $errors[] = 'Kategoriya nomini kiriting';
    if (str_len($category) > 60) $errors[] = 'Kategoriya nomi 60 belgidan oshmasin';

    if (isset($_POST['remove_image']) && $image !== '') {
        if (file_exists(UPLOAD_DIR . $image)) unlink(UPLOAD_DIR . $image);
        $image = '';
    }

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Rasm formati notoʻgʻri (faqat jpg, png, webp, gif)';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Rasm hajmi 5 MB dan katta boʻlmasligi kerak';
        } elseif (!@getimagesize($_FILES['image']['tmp_name'])) {
            $errors[] = 'Yuklangan fayl rasm emas';
        } else {
            $newName = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $newName)) {
                if ($image !== '' && file_exists(UPLOAD_DIR . $image)) unlink(UPLOAD_DIR . $image);
                $image = $newName;
            } else {
                $errors[] = 'Rasm yuklanmadi - uploads/ papkasini tekshiring';
            }
        }
    }

    if (!$errors) {
        $row = [
            'name' => $name,
            'brand' => $brand,
            'description' => $description,
            'price' => $price,
            'sizes' => $sizes,
            'category' => $category,
            'image' => $image,
            'is_active' => $is_active,
            'featured' => $featured,
            'color' => $color,
        ];
        product_save($row, $id);
        $_SESSION['flash'] = $id > 0 ? 'Mahsulot yangilandi' : 'Yangi mahsulot qoʻshildi';
        header('Location: dashboard.php');
        exit;
    }
    $product = ['brand' => $brand, 'name' => $name, 'description' => $description, 'price' => $price, 'sizes' => $sizes, 'category' => $category, 'image' => $image, 'is_active' => $is_active, 'featured' => $featured, 'color' => $color];
}
?>
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id > 0 ? 'Mahsulotni tahrirlash' : 'Yangi mahsulot' ?></title>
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
            <h1><?= $id > 0 ? 'Mahsulotni tahrirlash' : 'Yangi mahsulot' ?></h1>
            <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
            <?= csrf_field() ?>
            <div class="form-group"><label for="b">Brend (ixtiyoriy, masalan: Chanel)</label><input type="text" id="b" name="brand" value="<?= e($product['brand'] ?? '') ?>"></div>
            <div class="form-group"><label for="n">Nomi</label><input type="text" id="n" name="name" value="<?= e($product['name']) ?>" required></div>
            <div class="form-group"><label for="d">Tavsif</label><textarea id="d" name="description"><?= e($product['description']) ?></textarea></div>
            <?php
            $rows = [];
            foreach ((array)($product['sizes'] ?? []) as $z) {
                if ((int)($z['ml'] ?? 0) > 0) {
                    $rows[] = [(int)$z['ml'], (int)$z['price']];
                }
            }
            if (!$rows) {
                foreach ([3, 5, 10, 15, 20, 30] as $d) {
                    $rows[] = [$d, ''];
                }
            }
            $categoryOptions = ['Ayollar uchun', 'Erkaklar uchun', 'Unisex', 'Mashinalar uchun'];
            foreach (products_all() as $existingProduct) {
                $existingCategory = trim((string)($existingProduct['category'] ?? ''));
                if ($existingCategory !== '' && !in_array($existingCategory, $categoryOptions, true)) {
                    $categoryOptions[] = $existingCategory;
                }
            }
            $currentCategory = trim((string)($product['category'] ?? 'Unisex'));
            $hasCurrentCategory = in_array($currentCategory, $categoryOptions, true);
            if ($currentCategory !== '' && !$hasCurrentCategory) {
                $categoryOptions[] = $currentCategory;
                $hasCurrentCategory = true;
            }
            ?>
            <div class="form-group">
                <label>Hajmlar va narxlar (ml hisobida)</label>
                <div class="hint">Narx yozilgan qatorlar saytda chiqadi. Hajmni o‘zgartiring yoki qator qo‘shing (3, 5, 10, 15 ml ...).</div>
                <div class="permlrow"><input type="text" inputmode="numeric" id="perml" placeholder="1 ml narxi (so'm)"><button type="button" class="btn btn-outline" id="calc">Hisoblash</button></div>
                <div id="sizeRows">
                    <?php foreach ($rows as $r): ?>
                        <div class="size-row"><input type="text" inputmode="numeric" name="ml[]" value="<?= e($r[0]) ?>" placeholder="ml"><span>ml</span><input type="text" inputmode="numeric" name="sp[]" value="<?= e($r[1]) ?>" placeholder="narx (so'm)"><button type="button" class="rm" aria-label="Qatorni olib tashlash">✕</button></div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-outline" id="addSize">+ Hajm qo‘shish</button>
            </div>
            <div class="form-group"><label for="c">Kategoriya</label>
                <select id="c" name="category">
                    <?php foreach ($categoryOptions as $option): ?>
                        <option value="<?= e($option) ?>" <?= $currentCategory === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                    <option value="__new__" <?= !$hasCurrentCategory ? 'selected' : '' ?>>+ Yangi kategoriya qo‘shish</option>
                </select>
                <div class="form-group" id="new-category-wrap" <?= $hasCurrentCategory ? 'hidden' : '' ?>>
                    <label for="new-category">Yangi kategoriya nomi</label>
                    <input type="text" id="new-category" name="new_category" value="<?= !$hasCurrentCategory ? e($currentCategory) : '' ?>" maxlength="60" placeholder="Masalan: Mashinalar uchun">
                </div>
                <div class="hint">Yangi kategoriya shu mahsulot saqlangach katalog menyusida paydo bo‘ladi. Mashina iforlarini ham “Mashinalar uchun” kategoriyasiga qo‘shishingiz mumkin; narx odatdagidek ml hisobida kiritiladi.</div>
            </div>
            <div class="form-group"><label for="im">Rasm</label>
                <input type="file" data-max="900" id="im" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="hint">jpg, png, webp yoki gif — 5 MB gacha</div>
                <?php if (!empty($product['image'])): ?>
                    <div class="current-img">
                        <img src="<?= e(product_img($product, '../')) ?>" alt="">
                        <label class="checkbox-row"><input type="checkbox" name="remove_image" value="1"> Rasmni o'chirish</label>
                    </div>
                <?php endif; ?>
            </div>
            <div class="form-group"><label class="checkbox-row"><input type="checkbox" name="is_active" <?= !empty($product['is_active']) ? 'checked' : '' ?>> ✅ Saytda ko'rsatilsin (belgini olsangiz, mahsulot yashirinadi)</label></div>
            <div class="form-group"><label class="checkbox-row"><input type="checkbox" name="featured" <?= !empty($product['featured']) ? 'checked' : '' ?>> ⭐ Mashhur deb belgilash (bosh sahifada ko‘rsatiladi)</label></div>
            <div class="form-group">
                <label class="checkbox-row"><input type="checkbox" id="uc" name="use_color" <?= !empty($product['color']) ? 'checked' : '' ?>> 🎨 3D flakon uchun maxsus rang tanlash</label>
                <input type="color" id="col" name="color" value="<?= e($product['color'] ?? '' ?: '#caa45c') ?>" style="margin-top:8px;width:70px;height:40px;border:1px solid var(--border);border-radius:8px;background:none;cursor:pointer">
                <div class="hint">Bu rang atir ichidagi suyuqlik, qopqoq va navbar aksent rangiga qo‘llanadi. Belgilamasangiz, kategoriya rangidan (ayol/erkak/unisex) foydalanadi.</div>
            </div>
            <div class="form-actions"><button class="btn" type="submit">Saqlash</button><a class="btn btn-outline" href="dashboard.php">Bekor qilish</a></div>
        </form>
    </div>
    <script src="../assets/admin.js"></script>
    <script>
        (function() {
            var category = document.getElementById('c');
            var newCategory = document.getElementById('new-category-wrap');
            var newCategoryInput = document.getElementById('new-category');

            function toggleNewCategory() {
                var adding = category.value === '__new__';
                newCategory.hidden = !adding;
                newCategoryInput.required = adding;
            }
            category.addEventListener('change', toggleNewCategory);
            toggleNewCategory();
        })();
    </script>
    <script src="../assets/admin-notifications.js?v=3"></script>
    <script src="../assets/language.js?v=1"></script>
</body>

</html>