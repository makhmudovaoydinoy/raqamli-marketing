<?php
/**
 * ADMIN AKKAUNTINI XAVFSIZ YARATISH (faqat buyruq satridan ishlaydi, brauzerdan emas).
 *
 * Ishga tushirish (XAMPP, Windows) — loyiha papkasida terminal oching:
 *     C:\xampp\php\php.exe setup_admin.php
 *
 * Parol faylga yozilmaydi: u so'raladi va faqat hash ko'rinishida bazaga saqlanadi.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Bu skript faqat buyruq satridan ishga tushiriladi.');
}
require_once __DIR__ . '/includes/db.php';

$adminName = 'Maxmudova Oydinoy';

$exists = db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
if ($exists > 0) {
    exit("Administrator allaqachon mavjud. Yangi admin yaratilmadi.\n");
}

echo "Administrator: $adminName\n";
// readline() Windows'dagi XAMPP'da bo'lmasligi mumkin, shuning uchun STDIN ishlatiladi
function ask(string $q): string
{
    echo $q;
    return trim((string)fgets(STDIN));
}

$email = ask('Admin email: ');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { exit("Email noto'g'ri.\n"); }

$pass = ask('Parol (kamida 10 belgi, yozayotganda ko\'rinadi): ');
if (strlen($pass) < 10) { exit("Parol juda qisqa.\n"); }
if ($pass !== ask('Parolni takrorlang: ')) { exit("Parollar mos kelmadi.\n"); }

$st = db()->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'admin')");
$st->execute([$adminName, mb_strtolower($email), password_hash($pass, PASSWORD_DEFAULT)]);
echo "Administrator yaratildi. Endi shu email va parol bilan kirishingiz mumkin.\n";
