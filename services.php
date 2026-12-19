<?php
/** Xizmatlar ro'yxati + qidiruv (title, qisqa va to'liq tavsif bo'yicha). */
$pageTitle = 'Xizmatlar';
$banner = "Biznesingiz uchun kerakli xizmatni tanlang";
require_once __DIR__ . '/includes/functions.php';

$q = trim((string)($_GET['q'] ?? ''));
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $st = db()->prepare('SELECT * FROM services WHERE is_active = 1 AND (title LIKE ? OR short_desc LIKE ? OR description LIKE ?) ORDER BY id');
    $st->execute([$like, $like, $like]);
} else {
    $st = db()->query('SELECT * FROM services WHERE is_active = 1 ORDER BY id');
}
$services = $st->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <form method="get" class="row g-2 justify-content-center mb-4">
            <div class="col-md-6"><input type="search" name="q" class="form-control" placeholder="Xizmat qidirish (masalan: SEO)" value="<?= e($q) ?>"></div>
            <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search"></i> Qidirish</button>
                <?php if ($q !== ''): ?><a href="<?= e(url('services.php')) ?>" class="btn btn-outline-primary">Tozalash</a><?php endif; ?></div>
        </form>
        <?php if (!$services): ?>
            <div class="alert alert-info text-center">«<?= e($q) ?>» bo'yicha xizmat topilmadi.</div>
        <?php endif; ?>
        <div class="row g-4">
            <?php foreach ($services as $s): ?>
                <?php
                    $servicePhoto = $s['image'] ?: 'assets/img/service-seo.webp';
                    $titleLower = mb_strtolower($s['title']);
                    if (!$s['image']) {
                        if (str_contains($titleLower, 'smm') || str_contains($titleLower, 'ijtimoiy')) $servicePhoto = 'assets/img/service-smm.webp';
                        elseif (str_contains($titleLower, 'google') || str_contains($titleLower, 'target') || str_contains($titleLower, 'reklama')) $servicePhoto = 'assets/img/service-ads.webp';
                        elseif (str_contains($titleLower, 'kontent')) $servicePhoto = 'assets/img/service-content.webp';
                        elseif (str_contains($titleLower, 'veb') || str_contains($titleLower, 'web')) $servicePhoto = 'assets/img/service-webdesign.webp';
                        elseif (str_contains($titleLower, 'seo')) $servicePhoto = 'assets/img/service-seo.webp';
                    }
                ?>
                <div class="col-md-6 col-lg-4 reveal"><div class="card card-soft service-card p-0 overflow-hidden">
                    <img class="service-photo" src="<?= e(url($servicePhoto)) ?>" alt="<?= e($s['title']) ?>" loading="lazy">
                    <div class="p-4">
                    <div class="icon-box"><i class="bi <?= e($s['icon']) ?>"></i></div>
                    <h5><?= e($s['title']) ?></h5>
                    <p class="text-muted-soft mb-2"><?= e($s['short_desc']) ?></p>
                    <p class="small mb-3"><?= e($s['description']) ?></p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="price-tag"><?= (float)$s['price_from'] > 0 ? e(money($s['price_from'])) . ' <small class="text-muted-soft">/ oy</small>' : 'Narx kelishiladi' ?></span>
                        <a class="btn btn-primary btn-sm" href="<?= e(url('client/order_new.php?service=' . (int)$s['id'])) ?>">Buyurtma</a>
                    </div>
                    </div>
                </div></div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <p class="text-muted-soft mb-2">Sizga kerakli xizmat ro'yxatda yo'qmi?</p>
            <a class="btn btn-outline-primary" href="<?= e(url('contact.php')) ?>"><i class="bi bi-plus-circle"></i> Boshqa xizmat bo'yicha so'rov yuborish</a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
