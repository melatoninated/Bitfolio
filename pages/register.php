<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('pages/games.php');
}

$page_title = 'Register';
$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if (strlen($username) < 3) {
        $errors[] = 'Username minimal 3 karakter.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';
        $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $username, $email, $passwordHash, $role);

        if ($stmt->execute()) {
            set_flash('success', 'Registrasi berhasil. Silakan login.');
            redirect('pages/login.php');
        } else {
            $errors[] = 'Registrasi gagal. Username atau email mungkin sudah digunakan.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <p class="overline mb-2">New profile</p>
                <h1 class="display-5 fw-bold text-white mb-2">Register</h1>
                <p class="text-secondary mb-5">Buat akun untuk mencatat game, memberi rating, dan menulis review.</p>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?= e($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                <form method="POST" id="registerForm" novalidate class="editorial-rule pt-3">
                    <div class="mb-4">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" value="<?= e($username) ?>" required>
                        <div class="invalid-feedback-custom" data-error-for="username"></div>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?= e($email) ?>" required>
                        <div class="invalid-feedback-custom" data-error-for="email"></div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                        <div class="invalid-feedback-custom" data-error-for="password"></div>
                    </div>
                    <div class="mb-4">
                        <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control" required>
                        <div class="invalid-feedback-custom" data-error-for="password_confirm"></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">Register</button>
                </form>
                <p class="small text-center mt-3 mb-0">Sudah punya akun? <a href="<?= e(url('pages/login.php')) ?>">Login</a></p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
