<?php
/** Bosh sahifa: banner, haqiqiy statistika, xizmatlar, paketlar, portfolio, fikrlar. */
$pageTitle = 'Bosh sahifa';
require_once __DIR__ . '/includes/functions.php';

$pdo = db();
$services = $pdo->query('SELECT id, title, icon, short_desc, price_from, image FROM services WHERE is_active = 1 ORDER BY id')->fetchAll();
$packages = $pdo->query('SELECT * FROM packages WHERE is_active = 1 ORDER BY price')->fetchAll();
$works    = $pdo->query('SELECT title, category, image, is_demo FROM portfolio WHERE is_active = 1 ORDER BY id DESC LIMIT 3')->fetchAll();
$reviews  = $pdo->query("SELECT author, company, body, rating, is_demo FROM testimonials WHERE status = 'approved' ORDER BY id DESC LIMIT 3")->fetchAll();
// Statistika: faqat bazadagi HAQIQIY sonlar (to'qib chiqarilgan raqamlar yo'q)
$st = $pdo->query("SELECT
    (SELECT COUNT(*) FROM services WHERE is_active = 1) AS services,
    (SELECT COUNT(*) FROM packages WHERE is_active = 1) AS packages,
    (SELECT COUNT(*) FROM users WHERE role = 'client') AS clients,
    (SELECT COUNT(*) FROM orders WHERE status = 'completed') AS done")->fetch();

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-badge"><i class="bi bi-stars"></i> Raqamli marketing agentligi</span>
                <h1 class="mb-3">Biznesingizni raqamli dunyoda o'stiring</h1>
                <p class="lead mb-4">SEO, SMM, target reklama va boshqa xizmatlar orqali mijozlaringiz sonini oshiring. Buyurtma holatini esa shaxsiy kabinetingizda kuzating.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= e(url('services.php')) ?>" class="btn btn-white btn-lg">Xizmatlarni ko'rish</a>
                    <a href="<?= e(url('contact.php')) ?>" class="btn btn-ghost btn-lg">Bog'lanish</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= e(url('assets/img/hero.svg')) ?>" alt="Marketing statistikasi" class="hero-img">
            </div>
        </div>
    </div>
    <div class="hero-wave"><svg viewBox="0 0 1440 70" preserveAspectRatio="none" height="50" width="100%"><path fill="#f5f8fd" d="M0,40 C240,80 480,0 720,30 C960,60 1200,70 1440,20 L1440,70 L0,70 Z"/></svg></div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <?php foreach ([['Xizmat yo\'nalishlari', $st['services']], ['Xizmat paketlari', $st['packages']],
                            ['Ro\'yxatdan o\'tgan mijozlar', $st['clients']], ['Bajarilgan buyurtmalar', $st['done']]] as [$lbl, $num]): ?>
                <div class="col-6 col-md-3"><div class="card card-soft stat-box"><div class="num"><?= (int)$num ?></div><div class="lbl"><?= e($lbl) ?></div></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Xizmatlar</span><h2>Bizning xizmatlar</h2>
            <p>Raqamli marketingning barcha asosiy yo'nalishlari bir joyda</p>
        </div>
        <div class="row g-4">
            <?php foreach ($services as $s): ?>
                <div class="col-md-6 col-lg-4 reveal">
                    <a href="<?= e(url('services.php?q=' . urlencode($s['title']))) ?>" class="text-decoration-none text-reset">
                        <div class="card card-soft service-card p-0 overflow-hidden">
                            <?php $servicePhoto = $s['image'] ?: 'assets/img/service-seo.webp';
                                $titleLower = mb_strtolower($s['title']);
                                if (!$s['image']) {
                                    if (str_contains($titleLower, 'smm') || str_contains($titleLower, 'ijtimoiy')) $servicePhoto = 'assets/img/service-smm.webp';
                                    elseif (str_contains($titleLower, 'google') || str_contains($titleLower, 'target') || str_contains($titleLower, 'reklama')) $servicePhoto = 'assets/img/service-ads.webp';
                                    elseif (str_contains($titleLower, 'kontent')) $servicePhoto = 'assets/img/service-content.webp';
                                    elseif (str_contains($titleLower, 'veb') || str_contains($titleLower, 'web')) $servicePhoto = 'assets/img/service-webdesign.webp';
                                    elseif (str_contains($titleLower, 'seo')) $servicePhoto = 'assets/img/service-seo.webp';
                                } ?>
                            <img class="service-photo" src="<?= e(url($servicePhoto)) ?>" alt="<?= e($s['title']) ?>" loading="lazy">
                            <div class="p-4">
                            <div class="icon-box"><i class="bi <?= e($s['icon']) ?>"></i></div>
                            <h5><?= e($s['title']) ?></h5>
                            <p class="text-muted-soft"><?= e($s['short_desc']) ?></p>
                            <?php if ((float)$s['price_from'] > 0): ?><div class="price-tag mt-auto"><?= e(money($s['price_from'])) ?> dan <small class="text-muted-soft">/ oyiga</small></div><?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title"><span class="eyebrow">Qanday ishlaydi</span><h2>4 oddiy qadam</h2></div>
        <div class="row g-4">
            <?php foreach ([['Ro\'yxatdan o\'ting', 'Bir daqiqada akkaunt yarating.'], ['Xizmat tanlang', 'Xizmat, paket va muddatni belgilang, narx darhol ko\'rinadi.'],
                            ['Holatni kuzating', 'Buyurtma holatini kabinetingizda ko\'ring.'], ['Fikr qoldiring', 'Buyurtma bajarilgach fikringizni yozing.']] as $i => [$t, $d]): ?>
                <div class="col-md-6 col-lg-3 reveal"><div class="card card-soft p-4">
                    <div class="step-num"><?= $i + 1 ?></div><h5><?= e($t) ?></h5><p class="text-muted-soft mb-0"><?= e($d) ?></p>
                </div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($packages): ?>
<section class="section section-soft">
    <div class="container">
        <div class="section-title"><span class="eyebrow">Narxlar</span><h2>Xizmat paketlari</h2><p>Narxlar namunaviy bo'lib, admin panelda o'zgartiriladi.</p></div>
        <div class="row g-4 justify-content-center">
            <?php foreach ($packages as $p): ?>
                <div class="col-md-6 col-lg-4 reveal"><div class="card card-soft price-card text-center <?= $p['is_popular'] ? 'popular' : '' ?>">
                    <?php if ($p['is_popular']): ?><span class="ribbon">Eng ommabop</span><?php endif; ?>
                    <h4><?= e($p['name']) ?></h4>
                    <div class="amount"><?= e(money($p['price'])) ?></div><div class="text-muted-soft"><?= e($p['period']) ?></div>
                    <a href="<?= e(url('pricing.php')) ?>" class="btn btn-outline-primary mt-3">Batafsil</a>
                </div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($works): ?>
<section class="section section-white">
    <div class="container">
        <div class="section-title"><span class="eyebrow">Portfolio</span><h2>Namunaviy loyihalar</h2></div>
        <div class="row g-4">
            <?php foreach ($works as $w): ?>
                <div class="col-md-4 reveal"><div class="card card-soft pf-card">
                    <div class="pf-img"><img src="<?= e(url($w['image'] ?: 'assets/img/pf-seo.svg')) ?>" alt="<?= e($w['title']) ?>" loading="lazy"></div>
                    <div class="p-3"><span class="badge bg-primary"><?= e($w['category']) ?></span> <?= demo_badge($w['is_demo']) ?>
                        <h6 class="mt-2 mb-0"><?= e($w['title']) ?></h6></div>
                </div></div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4"><a href="<?= e(url('portfolio.php')) ?>" class="btn btn-outline-primary">Barcha loyihalar</a></div>
    </div>
</section>
<?php endif; ?>

<?php if ($reviews): ?>
<section class="section">
    <div class="container">
        <div class="section-title"><span class="eyebrow">Fikrlar</span><h2>Mijozlar fikrlari</h2></div>
        <div class="row g-4">
            <?php foreach ($reviews as $r): ?>
                <div class="col-md-4 reveal"><div class="card card-soft quote-card">
                    <div class="stars mb-2"><?= stars((int)$r['rating']) ?></div>
                    <p><?= e($r['body']) ?></p>
                    <strong><?= e($r['author']) ?></strong> <?= demo_badge($r['is_demo']) ?>
                    <?php if ($r['company']): ?><div class="small text-muted-soft"><?= e($r['company']) ?></div><?php endif; ?>
                </div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section pt-0">
    <div class="container"><div class="cta">
        <h2>Loyihangizni bugun boshlaymizmi?</h2>
        <p class="mb-4">Ro'yxatdan o'ting yoki bizga xabar yozing.</p>
        <a href="<?= e(url(current_user() ? 'client/order_new.php' : 'register.php')) ?>" class="btn btn-white btn-lg me-2">Buyurtma berish</a>
        <a href="<?= e(url('contact.php')) ?>" class="btn btn-ghost btn-lg">Savol berish</a>
    </div></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
