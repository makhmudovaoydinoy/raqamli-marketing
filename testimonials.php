<?php
/** Mijozlar fikrlari. Faqat admin tasdiqlagan (approved) fikrlar ko'rinadi. */
$pageTitle = 'Mijozlar fikrlari';
$banner = "Mijozlarimiz nima deydi. Demo fikrlar «Demo» deb belgilangan";
require_once __DIR__ . '/includes/functions.php';
$reviews = db()->query("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY id DESC")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section"><div class="container">
    <?php if (!$reviews): ?><div class="alert alert-info text-center">Hozircha fikrlar yo'q.</div><?php endif; ?>
    <div class="row g-4">
        <?php foreach ($reviews as $r): ?>
            <div class="col-md-6 col-lg-4 reveal"><div class="card card-soft quote-card">
                <div class="quote-mark">&ldquo;</div>
                <div class="stars mb-2"><?= stars((int)$r['rating']) ?></div>
                <p><?= e($r['body']) ?></p>
                <strong><?= e($r['author']) ?></strong> <?= demo_badge($r['is_demo']) ?>
                <?php if ($r['company']): ?><div class="small text-muted-soft"><?= e($r['company']) ?></div><?php endif; ?>
            </div></div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-5 text-muted-soft">Buyurtmangiz bajarilgach, shaxsiy kabinetingizdan fikr qoldirishingiz mumkin.
        <div class="mt-2"><a class="btn btn-outline-primary" href="<?= e(url('client/orders.php')) ?>">Buyurtmalarim</a></div></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
