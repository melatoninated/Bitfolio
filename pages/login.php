<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('pages/games.php');
}

$page_title = 'Login';
$errors = [];
$usernameOrEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username_or_email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usernameOrEmail === '') {
        $errors[] = 'Username atau email wajib diisi.';
    }
    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT user_id, username, email, password_hash, role FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'] ?? 'user';
            set_flash('success', 'Login berhasil. Selamat datang di Bitfolio!');
            redirect('pages/games.php');
        } else {
            $errors[] = 'Username/email atau password salah.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <p class="overline mb-2">Secure access</p>
                <h1 class="display-5 fw-bold text-white mb-2">Login</h1>
                <p class="text-secondary mb-5">Masuk untuk mencatat status, memberi rating, dan mengulas game.</p>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?= e($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                <form method="POST" id="loginForm" novalidate class="editorial-rule pt-3">
                    <div class="mb-4">
                        <label for="username_or_email" class="form-label">Username atau Email</label>
                        <input type="text" name="username_or_email" id="username_or_email" class="form-control" value="<?= e($usernameOrEmail) ?>" required>
                        <div class="invalid-feedback-custom" data-error-for="username_or_email"></div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                        <div class="invalid-feedback-custom" data-error-for="password"></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">Login</button>
                </form>

                <p class="small text-secondary mt-4 mb-0">Admin demo: <strong>naufal</strong> / <strong>password123</strong></p>
                <p class="small text-secondary mb-0">User demo: <strong>raka</strong> / <strong>password123</strong></p>
                <p class="small text-center mt-3 mb-0">Belum punya akun? <a href="<?= e(url('pages/register.php')) ?>">Register</a></p>
                </div>
            </div>
        </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
