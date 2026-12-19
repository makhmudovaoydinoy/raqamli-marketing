<?php
/**
 * 1-bosqichdagi bazani 2-bosqichga XAVFSIZ yangilaydi.
 * Mavjud mijozlar va ma'lumotlar O'CHIRILMAYDI, faqat yangi ustunlar qo'shiladi.
 * Skriptni ikki marta ishga tushirsangiz ham zarar yo'q.
 *
 * Ishga tushirish:  C:\xampp\php\php.exe migrate_stage2.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Bu skript faqat buyruq satridan ishga tushiriladi.');
}
require_once __DIR__ . '/includes/db.php';
$pdo = db();

function has_col(PDO $pdo, string $t, string $c): bool
{
    $st = $pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS
                         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
    $st->execute([$t, $c]);
    return (int)$st->fetchColumn() > 0;
}

function add_col(PDO $pdo, string $t, string $c, string $def): void
{
    if (has_col($pdo, $t, $c)) {
        echo "  = $t.$c allaqachon bor\n";
        return;
    }
    $pdo->exec("ALTER TABLE `$t` ADD COLUMN `$c` $def");
    echo "  + $t.$c qo'shildi\n";
}

echo "Baza yangilanmoqda...\n";
add_col($pdo, 'services', 'image', 'VARCHAR(255) NULL AFTER description');
add_col($pdo, 'services', 'price_from', 'DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER description');
add_col($pdo, 'portfolio', 'image', 'VARCHAR(255) NULL AFTER description');
add_col($pdo, 'team', 'photo', 'VARCHAR(255) NULL AFTER bio');
add_col($pdo, 'orders', 'months', 'TINYINT UNSIGNED NOT NULL DEFAULT 1 AFTER message');
add_col($pdo, 'orders', 'total_price', 'DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER months');
add_col($pdo, 'testimonials', 'user_id', 'INT UNSIGNED NULL');
add_col($pdo, 'testimonials', 'order_id', 'INT UNSIGNED NULL');
add_col($pdo, 'testimonials', 'status', "ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved'");

if (has_col($pdo, 'testimonials', 'is_visible')) {
    $pdo->exec("UPDATE testimonials SET status = 'rejected' WHERE is_visible = 0");
}

// Demo narxlar (faqat narxi hali 0 bo'lgan xizmatlarga). Keyin admin panelda o'zgartirish mumkin.
$prices = [
    'SEO optimallashtirish' => 1200000, 'SMM (ijtimoiy tarmoqlar)' => 1500000,
    'Target reklama' => 1800000, 'Google Ads' => 2000000,
    'Kontent marketing' => 1000000, 'Veb-dizayn' => 2500000,
];
$up = $pdo->prepare('UPDATE services SET price_from = ? WHERE title = ? AND price_from = 0');
foreach ($prices as $title => $price) {
    $up->execute([$price, $title]);
}
// Demo portfolio rasmlari (faqat rasmi yo'q demo yozuvlarga)
$pf = ['SEO' => 'pf-seo', 'SMM' => 'pf-smm', 'Target' => 'pf-target'];
$upi = $pdo->prepare('UPDATE portfolio SET image = ? WHERE category = ? AND is_demo = 1 AND image IS NULL');
foreach ($pf as $cat => $file) {
    $upi->execute(["assets/img/$file.svg", $cat]);
}
echo "Tayyor. Baza 2-bosqich uchun yangilandi.\n";
