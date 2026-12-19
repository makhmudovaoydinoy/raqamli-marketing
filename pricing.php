<?php
/** Narxlar: paketlar, paketlarni taqqoslash jadvali va narx kalkulyatori. */
$pageTitle = 'Narxlar va paketlar';
$banner = "Narxlar namunaviy (demo). Admin panelda o'zgartiriladi";
require_once __DIR__ . '/includes/functions.php';

$packages = db()->query('SELECT * FROM packages WHERE is_active = 1 ORDER BY price')->fetchAll();
$services = db()->query('SELECT id, title, price_from FROM services WHERE is_active = 1 ORDER BY id')->fetchAll();

// Taqqoslash jadvali uchun: har bir paketning imkoniyatlari ro'yxati
$featuresOf = [];
$allFeatures = [];
foreach ($packages as $p) {
    $list = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string)$p['features']))));
    $featuresOf[$p['id']] = $list;
    foreach ($list as $f) { $allFeatures[$f] = true; }
}
$allFeatures = array_keys($allFeatures);

$extraScripts = [url('assets/js/calculator.js')];
require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <?php foreach ($packages as $p): ?>
                <div class="col-md-6 col-lg-4 reveal"><div class="card card-soft price-card <?= $p['is_popular'] ? 'popular' : '' ?>">
                    <?php if ($p['is_popular']): ?><span class="ribbon">Eng ommabop</span><?php endif; ?>
                    <h4 class="text-center"><?= e($p['name']) ?></h4>
                    <div class="text-center"><span class="amount"><?= e(money($p['price'])) ?></span><div class="text-muted-soft"><?= e($p['period']) ?></div></div>
                    <ul><?php foreach ($featuresOf[$p['id']] as $f): ?><li><i class="bi bi-check-circle-fill"></i><?= e($f) ?></li><?php endforeach; ?></ul>
                    <a href="<?= e(url('client/order_new.php?package=' . (int)$p['id'])) ?>" class="btn btn-primary w-100 mt-auto">Tanlash</a>
                </div></div>
            <?php endforeach; ?>
        </div>
        <?php if (!$packages): ?><div class="alert alert-info text-center">Hozircha paketlar qo'shilmagan.</div><?php endif; ?>
    </div>
</section>

<?php if ($packages): ?>
<section class="section section-white">
    <div class="container">
        <div class="section-title"><span class="eyebrow">Taqqoslash</span><h2>Paketlarni taqqoslang</h2></div>
        <div class="table-responsive"><table class="table table-bordered compare-table bg-white">
            <thead class="table-light"><tr><th>Imkoniyat</th><?php foreach ($packages as $p): ?><th><?= e($p['name']) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
                <tr><td><strong>Narxi</strong></td><?php foreach ($packages as $p): ?><td><strong><?= e(money($p['price'])) ?></strong> / <?= e($p['period']) ?></td><?php endforeach; ?></tr>
                <?php foreach ($allFeatures as $f): ?>
                    <tr><td><?= e($f) ?></td>
                    <?php foreach ($packages as $p): ?>
                        <td><?= in_array($f, $featuresOf[$p['id']], true) ? '<i class="bi bi-check-lg text-success fs-5"></i>' : '<i class="bi bi-dash text-muted"></i>' ?></td>
                    <?php endforeach; ?></tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-title"><span class="eyebrow">Kalkulyator</span><h2>Narxni hisoblang</h2><p>6 oy va undan ko'pga 10%, 12 oyga 15% chegirma.</p></div>
        <div class="row justify-content-center"><div class="col-lg-8"><div class="calc-box">
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Xizmat</label>
                    <select id="calc-service" class="form-select"><?php foreach ($services as $s): ?>
                        <option value="<?= (int)$s['id'] ?>" data-price="<?= e((string)(float)$s['price_from']) ?>"><?= e($s['title']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><label class="form-label">Paket (ixtiyoriy)</label>
                    <select id="calc-package" class="form-select"><option value="" data-price="0">Paketsiz</option><?php foreach ($packages as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" data-price="<?= e((string)(float)$p['price']) ?>"><?= e($p['name']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-3"><label class="form-label">Muddat</label>
                    <select id="calc-months" class="form-select"><?php for ($i = 1; $i <= 12; $i++): ?><option value="<?= $i ?>"><?= $i ?> oy</option><?php endfor; ?></select></div>
            </div>
            <hr>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="small">Oylik narx: <strong id="calc-unit">—</strong> &middot; Chegirma: <strong id="calc-discount">0%</strong>
                    <div class="calc-total" id="calc-total">—</div></div>
                <a id="calc-cta" class="btn btn-primary btn-lg" data-base="<?= e(url('client/order_new.php')) ?>" href="<?= e(url('client/order_new.php')) ?>">Buyurtma berish</a>
            </div>
        </div></div></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
