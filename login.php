<?php
/** Tizimga kirish. Muvaffaqiyatsiz urinishlar sessiyada sanaladi (oddiy himoya). */
$pageTitle = 'Kirish';
require_once __DIR__ . '/includes/functions.php';

if (current_user()) { redirect('index.php'); }

$error = '';
$email = '';
$_SESSION['fails'] = $_SESSION['fails'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = mb_strtolower(post('email'));
    $pass  = (string)($_POST['password'] ?? '');

    if ($_SESSION['fails'] >= 5 && time() < ($_SESSION['lock_until'] ?? 0)) {
        $error = "Juda ko'p urinish. Bir necha daqiqadan so'ng qayta urinib ko'ring.";
    } else {
        $st = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch();

        if ($row && password_verify($pass, $row['password_hash'])) {
            $_SESSION['fails'] = 0;
            login_user((int)$row['id']);
            redirect(is_admin() ? 'admin/index.php' : 'client/dashboard.php');
        }
        $_SESSION['fails']++;
        if ($_SESSION['fails'] >= 5) { $_SESSION['lock_until'] = time() + 300; }
        $error = "Email yoki parol noto'g'ri."; // qaysi biri xato ekanini aytmaymiz
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="card card-soft auth-card p-4">
        <h3 class="mb-3">Tizimga kirish</h3>
        <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required></div>
            <div class="mb-3"><label class="form-label">Parol</label>
                <input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Kirish</button>
        </form>
        <p class="mt-3 mb-0 text-center">Akkauntingiz yo'qmi? <a href="<?= e(url('register.php')) ?>">Ro'yxatdan o'tish</a></p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
