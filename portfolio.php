<?php
/** Portfolio + kategoriya filtri (?cat=SEO). */
$pageTitle = 'Portfolio';
$banner = "Namunaviy loyihalar. Demo yozuvlar «Demo» deb belgilangan";
require_once __DIR__ . '/includes/functions.php';

$cats = db()->query('SELECT DISTINCT category FROM portfolio WHERE is_active = 1 ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$cat = (string)($_GET['cat'] ?? '');
if ($cat !== '' && in_array($cat, $cats, true)) {
    $st = db()->prepare('SELECT * FROM portfolio WHERE is_active = 1 AND category = ? ORDER BY id DESC');
    $st->execute([$cat]);
} else {
    $cat = '';
    $st = db()->query('SELECT * FROM portfolio WHERE is_active = 1 ORDER BY id DESC');
}
$works = $st->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <a class="chip <?= $cat === '' ? 'active' : '' ?>" href="<?= e(url('portfolio.php')) ?>">Barchasi</a>
            <?php foreach ($cats as $c): ?>
                <a class="chip <?= $cat === $c ? 'active' : '' ?>" href="<?= e(url('portfolio.php?cat=' . urlencode($c))) ?>"><?= e($c) ?></a>
            <?php endforeach; ?>
        </div>
        <?php if (!$works): ?><div class="alert alert-info text-center">Hozircha loyihalar yo'q.</div><?php endif; ?>
        <div class="row g-4">
            <?php foreach ($works as $w): ?>
                <div class="col-md-6 col-lg-4 reveal"><div class="card card-soft pf-card">
                    <div class="pf-img"><img src="<?= e(url($w['image'] ?: 'assets/img/pf-seo.svg')) ?>" alt="<?= e($w['title']) ?>" loading="lazy"></div>
                    <div class="p-3">
                        <span class="badge bg-primary"><?= e($w['category']) ?></span> <?= demo_badge($w['is_demo']) ?>
                        <h6 class="mt-2"><?= e($w['title']) ?></h6>
                        <p class="small text-muted-soft mb-0"><?= e($w['description']) ?></p>
                    </div>
                </div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
