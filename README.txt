XON ATIR PARFUM - PHP sayt
==========================
Baza va PHP kengaytmalar kerak emas. Ma'lumotlar data/store.php, rasmlar uploads/ papkasida.
Zaxira nusxa uchun shu ikki joyni saqlab qo'ying.

ISHGA TUSHIRISH:  papka ichida  php -S localhost:8000   ->  http://localhost:8000
Admin panel:      /admin/login.php   (login: admin, parol: o'zingiz qo'ygan)

ADMIN PANELDA: mahsulotlar (brend, rasm, hajm va narxlar; mavjud kategoriyani tanlang yoki yangi kategoriya qo‘shing, masalan "Mashinalar uchun"), narxlar (hamma mahsulotlarga 1 ml narxi),
buyurtmalar (yangi -> qabul qilindi -> dastavkada -> yetkazildi -> o'chirish), bosh sahifa rasmi, parol.

KATALOG: config/seed.php dagi atirlar (narxlari NAMUNA). Atirlar ml hisobida: 3, 5, 10 ... (admin > Narxlar).
TIL: sayt va admin panelda "Кириллча / Lotincha" tugmasi orqali o‘zbek lotin va kirill yozuvini almashtirish mumkin; tanlov brauzerda saqlanadi.
SOZLAMALAR: telefon, Telegram, Instagram, manzil -> config/db.php (SHOP_...)
BOSH SAHIFA: eng mashhur/ko'p sotilgan atir 3D flakon sifatida chiqadi (sichqoncha/barmoq bilan aylantiriladi); chetdagi strelkalar
boshqa atirga o'tkazadi (rangi va yorlig'i almashadi). Admin bosh sahifaga rasm yuklasa, 3D o'rniga o'sha rasm chiqadi.
3D: assets/hero3d.js (bosh sahifa) va assets/dist/catalog3d.js (katalog sahifasi) — ikkalasi ham tayyor.
Katalogning 3D manba kodi (uni o'zgartirish uchun kerak bo'lsa) alohida berilgan, saytning o'ziga kerak emas.
BOSH SAHIFA: eng ko'p buyurtma qilingan va admin "Mashhur" deb belgilagan atirlar chiqadi (eng avval mashhurlar, keyin ko'p sotilganlar).
HOSTINGGA: faqat shu papkadagi fayllar kerak; node_modules kerak emas.
TALAB: PHP 7.4+. data/ va uploads/ papkalariga yozish huquqi kerak.
