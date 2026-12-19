<?php
/** Jamoa a'zolari. */
$pageTitle = 'Jamoa';
$banner = "Loyihalaringiz ustida ishlaydigan mutaxassislar. Demo a'zolar «Demo» deb belgilangan";
require_once __DIR__ . '/includes/functions.php';
$team = db()->query('SELECT * FROM team WHERE is_active = 1 ORDER BY id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section"><div class="container">
    <?php if (!$team): ?><div class="alert alert-info text-center">Jamoa a'zolari hali qo'shilmagan.</div><?php endif; ?>
    <div class="row g-4 justify-content-center">
        <?php foreach ($team as $m): ?>
            <div class="col-sm-6 col-lg-3 reveal"><div class="card card-soft text-center p-4">
                <?php if ($m['photo']): ?><img class="avatar" src="<?= e(url($m['photo'])) ?>" alt="<?= e($m['full_name']) ?>">
                <?php else: ?><div class="avatar"><?= e(initials($m['full_name'])) ?></div><?php endif; ?>
                <h5 class="mb-1"><?= e($m['full_name']) ?></h5>
                <div class="mb-2" style="color:var(--blue)"><?= e($m['position']) ?> <?= demo_badge($m['is_demo']) ?></div>
                <p class="small text-muted-soft mb-0"><?= e((string)$m['bio']) ?></p>
            </div></div>
        <?php endforeach; ?>
    </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
