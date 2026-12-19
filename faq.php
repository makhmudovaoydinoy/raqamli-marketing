<?php
/** Ko'p beriladigan savollar (accordion). */
$pageTitle = "Ko'p beriladigan savollar";
$banner = "Javob topa olmasangiz, bizga yozing";
require_once __DIR__ . '/includes/functions.php';
$faq = db()->query('SELECT * FROM faq WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section"><div class="container"><div class="row justify-content-center"><div class="col-lg-8">
    <?php if (!$faq): ?><div class="alert alert-info text-center">Savollar hali qo'shilmagan.</div><?php endif; ?>
    <div class="accordion" id="faqList">
        <?php foreach ($faq as $i => $f): ?>
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button <?= $i ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#f<?= (int)$f['id'] ?>"><?= e($f['question']) ?></button></h2>
                <div id="f<?= (int)$f['id'] ?>" class="accordion-collapse collapse <?= $i ? '' : 'show' ?>" data-bs-parent="#faqList"><div class="accordion-body"><?= nl2br(e($f['answer'])) ?></div></div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4"><a href="<?= e(url('contact.php')) ?>" class="btn btn-primary">Savol yuborish</a></div>
</div></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
