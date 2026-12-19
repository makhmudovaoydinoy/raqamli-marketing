<?php
/** Aloqa: forma xabarni `messages` jadvaliga saqlaydi. Spamdan himoya: CSRF, yashirin maydon, vaqt cheklovi. */
$pageTitle = 'Aloqa';
$banner = "Savolingiz bormi? Xabar yozing, tez orada javob beramiz";
require_once __DIR__ . '/includes/functions.php';

$user = current_user();
$old = ['name' => $user['full_name'] ?? '', 'email' => $user['email'] ?? '', 'subject' => '', 'body' => ''];
$errors = [];

if (is_post()) {
    csrf_verify();
    $old = ['name' => post('name'), 'email' => mb_strtolower(post('email')), 'subject' => post('subject'), 'body' => post('body')];

    if (post('website') !== '') {              // yashirin "tuzoq" maydon: faqat botlar to'ldiradi
        redirect('contact.php');
    }
    if (time() - (int)($_SESSION['last_msg'] ?? 0) < 30) {
        $errors[] = "Iltimos, keyingi xabarni yuborishdan oldin 30 soniya kuting.";
    }
    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 100) { $errors[] = 'Ismingizni kiriting (2-100 belgi).'; }
    if (!valid_email($old['email'])) { $errors[] = "Email manzili noto'g'ri."; }
    if (mb_strlen($old['subject']) < 3 || mb_strlen($old['subject']) > 150) { $errors[] = 'Mavzu 3 dan 150 gacha belgi bo\'lsin.'; }
    if (mb_strlen($old['body']) < 10 || mb_strlen($old['body']) > 3000) { $errors[] = 'Xabar 10 dan 3000 gacha belgi bo\'lsin.'; }

    if (!$errors) {
        db()->prepare('INSERT INTO messages (name, email, subject, body) VALUES (?, ?, ?, ?)')
            ->execute([$old['name'], $old['email'], $old['subject'], $old['body']]);
        $_SESSION['last_msg'] = time();
        flash('success', "Xabaringiz yuborildi. Rahmat!");
        redirect('contact.php');
    }
}
require __DIR__ . '/includes/header.php';
$tel = preg_replace('/\s+/', '', CONTACT_PHONE);
?>
<section class="section"><div class="container"><div class="row g-5">
    <div class="col-lg-7">
        <div class="card card-soft p-4">
            <h4 class="mb-3">Xabar yuborish</h4>
            <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px" aria-hidden="true">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Ismingiz</label><input name="name" class="form-control" value="<?= e($old['name']) ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required></div>
                    <div class="col-12"><label class="form-label">Mavzu</label><input name="subject" class="form-control" value="<?= e($old['subject']) ?>" required></div>
                    <div class="col-12"><label class="form-label">Xabar</label><textarea name="body" rows="5" class="form-control" required><?= e($old['body']) ?></textarea></div>
                    <div class="col-12"><button class="btn btn-primary btn-lg"><i class="bi bi-send"></i> Yuborish</button></div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <h4 class="mb-3">Tezkor aloqa</h4>
        <a class="contact-link" href="tel:<?= e($tel) ?>"><div class="icon-box"><i class="bi bi-telephone"></i></div><div><strong>Telefon</strong><div class="small text-muted-soft"><?= e(CONTACT_PHONE) ?></div></div></a>
        <a class="contact-link" href="<?= e(CONTACT_TELEGRAM) ?>" target="_blank" rel="noopener"><div class="icon-box"><i class="bi bi-telegram"></i></div><div><strong>Telegram</strong><div class="small text-muted-soft">Yozish uchun bosing</div></div></a>
        <a class="contact-link" href="mailto:<?= e(CONTACT_EMAIL) ?>"><div class="icon-box"><i class="bi bi-envelope"></i></div><div><strong>Email</strong><div class="small text-muted-soft"><?= e(CONTACT_EMAIL) ?></div></div></a>
        <p class="small text-muted-soft">Eslatma: telefon, Telegram va email hozircha demo qiymatlar. <code>config/config.php</code> faylida o'zgartiriladi.</p>
    </div>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
