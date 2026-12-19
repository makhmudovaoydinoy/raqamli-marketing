<?php
/** Biz haqimizda. Matnda to'qib chiqarilgan raqam yoki yutuqlar yo'q. */
$pageTitle = 'Biz haqimizda';
$banner = "Raqamli marketing yo'nalishida aniq reja va shaffof natija";
require_once __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6"><img src="<?= e(url('assets/img/about.svg')) ?>" alt="Maqsad va strategiya" class="img-fluid rounded-4 shadow"></div>
            <div class="col-lg-6">
                <span class="text-uppercase fw-semibold small" style="color:var(--blue)">Bizning yondashuv</span>
                <h2 class="mb-3">Biznesingiz uchun aniq maqsad va o'lchanadigan natija</h2>
                <p>«Raqamli marketing xizmatlari» — bu SEO, SMM, target reklama, Google Ads, kontent marketing va veb-dizayn xizmatlarini bitta platformada jamlagan agentlik sayti.</p>
                <p>Mijoz xizmatni tanlaydi, narxni oldindan ko'radi, buyurtma beradi va uning holatini shaxsiy kabinetda kuzatib boradi.</p>
                <p class="small text-muted-soft border-start border-3 ps-3">Eslatma: bu sayt universitet o'quv loyihasi sifatida yaratilgan (muallif: <?= e(SITE_AUTHOR) ?>). Portfolio, jamoa va fikrlar bo'limlaridagi namunaviy ma'lumotlar «Demo» deb belgilangan.</p>
            </div>
        </div>
    </div>
</section>
<section class="section section-white">
    <div class="container">
        <div class="section-title"><span class="eyebrow">Qadriyatlar</span><h2>Biz nimaga tayanamiz</h2></div>
        <div class="row g-4">
            <?php foreach ([['bi-bullseye', 'Aniq maqsad', 'Har bir loyiha biznes maqsadini aniqlashdan boshlanadi.'],
                            ['bi-eye', 'Shaffoflik', 'Narx va buyurtma holati har doim ko\'rinib turadi.'],
                            ['bi-graph-up', 'Tahlil', 'Qarorlar taxmin emas, ma\'lumotlarga asoslanadi.'],
                            ['bi-chat-heart', 'Muloqot', 'Savollaringizga tez va tushunarli javob beramiz.']] as [$ic, $t, $d]): ?>
                <div class="col-md-6 col-lg-3 reveal"><div class="card card-soft service-card p-4">
                    <div class="icon-box"><i class="bi <?= e($ic) ?>"></i></div><h5><?= e($t) ?></h5><p class="text-muted-soft mb-0"><?= e($d) ?></p>
                </div></div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5"><a href="<?= e(url('contact.php')) ?>" class="btn btn-primary btn-lg">Biz bilan bog'lanish</a></div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
