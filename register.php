<?php
/** Mijoz ro'yxatdan o'tishi. Rol har doim 'client' — admin bo'lish imkoni yo'q. */
$pageTitle = "Ro'yxatdan o'tish";
require_once __DIR__ . '/includes/functions.php';

if (current_user()) { redirect('index.php'); }

$errors = [];
$old = ['full_name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $old = ['full_name' => post('full_name'), 'email' => mb_strtolower(post('email')), 'phone' => post('phone')];
    $pass  = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password2'] ?? '');

    // Server tomonida tekshirish
    if (mb_strlen($old['full_name']) < 3 || mb_strlen($old['full_name']) > 100) {
        $errors[] = "Ism-familiya 3 dan 100 gacha belgi bo'lishi kerak.";
    }
    if (!valid_email($old['email'])) { $errors[] = "Email manzili noto'g'ri."; }
    if (!valid_phone($old['phone'])) { $errors[] = "Telefon raqami noto'g'ri."; }
    if (strlen($pass) < 8) { $errors[] = "Parol kamida 8 belgidan iborat bo'lishi kerak."; }
    if ($pass !== $pass2) { $errors[] = 'Parollar bir-biriga mos kelmadi.'; }

    if (!$errors) {
        $st = db()->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$old['email']]);
        if ($st->fetch()) {
            $errors[] = "Bu email bilan ro'yxatdan o'tilgan.";
        }
    }

    if (!$errors) {
        $st = db()->prepare("INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, 'client')");
        $st->execute([$old['full_name'], $old['email'], $old['phone'] ?: null, password_hash($pass, PASSWORD_DEFAULT)]);
        login_user((int)db()->lastInsertId());
        flash('success', "Ro'yxatdan muvaffaqiyatli o'tdingiz! Endi xizmatga buyurtma berishingiz mumkin.");
        redirect('client/dashboard.php');
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="card card-soft auth-card p-4">
        <h3 class="mb-3">Ro'yxatdan o'tish</h3>
        <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Ism-familiya</label>
                <input type="text" name="full_name" class="form-control" value="<?= e($old['full_name']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($old['email']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Telefon (ixtiyoriy)</label>
                <input type="text" name="phone" class="form-control" value="<?= e($old['phone']) ?>"></div>
            <div class="mb-3"><label class="form-label">Parol (kamida 8 belgi)</label>
                <input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Parolni takrorlang</label>
                <input type="password" name="password2" class="form-control" required></div>
            <button class="btn btn-primary w-100">Ro'yxatdan o'tish</button>
        </form>
        <p class="mt-3 mb-0 text-center">Akkauntingiz bormi? <a href="<?= e(url('login.php')) ?>">Kirish</a></p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
