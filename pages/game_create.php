<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$page_title = 'Tambah Game';

$genres = get_genres($conn);
$platforms = get_platforms($conn);
$errors = [];
$title = '';
$description = '';
$coverImage = '';
$selectedGenres = [];
$selectedPlatforms = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $coverImage = basename(trim($_POST['cover_image'] ?? ''));
    $selectedGenres = array_map('intval', $_POST['genres'] ?? []);
    $selectedPlatforms = array_map('intval', $_POST['platforms'] ?? []);

    if (strlen($title) < 2) {
        $errors[] = 'Judul game minimal 2 karakter.';
    }
    if (strlen($description) < 10) {
        $errors[] = 'Deskripsi minimal 10 karakter.';
    }
    if (empty($selectedGenres)) {
        $errors[] = 'Pilih minimal satu genre.';
    }
    if (empty($selectedPlatforms)) {
        $errors[] = 'Pilih minimal satu platform.';
    }

    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare('INSERT INTO games (title, description, cover_image) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $title, $description, $coverImage);
            $stmt->execute();
            $gameId = $conn->insert_id;

            $genreStmt = $conn->prepare('INSERT INTO game_genres (game_id, genre_id) VALUES (?, ?)');
            foreach ($selectedGenres as $genreId) {
                $genreStmt->bind_param('ii', $gameId, $genreId);
                $genreStmt->execute();
            }

            $platformStmt = $conn->prepare('INSERT INTO game_platforms (game_id, platform_id) VALUES (?, ?)');
            foreach ($selectedPlatforms as $platformId) {
                $platformStmt->bind_param('ii', $gameId, $platformId);
                $platformStmt->execute();
            }

            $conn->commit();
            set_flash('success', 'Game baru berhasil ditambahkan.');
            redirect('pages/games.php');
        } catch (Throwable $e) {
            $conn->rollback();
            $errors[] = 'Gagal menambahkan game: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="container page-section">
    <div class="row g-5">
        <div class="col-lg-4">
            <p class="overline mb-2">Create entry</p>
            <h1 class="display-5 fw-bold text-white mb-3">Tambah Game</h1>
            <p class="text-secondary">Masukkan data game baru, lalu pilih minimal satu genre dan platform.</p>
            <a href="<?= e(url('pages/games.php')) ?>" class="small">Kembali ke katalog</a>
        </div>
        <div class="col-lg-8">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?= e($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="gameForm" novalidate class="editorial-rule pt-3">
                <div class="mb-4">
                    <label for="title" class="form-label">Judul Game</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?= e($title) ?>" required>
                    <div class="invalid-feedback-custom" data-error-for="title"></div>
                </div>

                <div class="mb-5">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="5" class="form-control" required><?= e($description) ?></textarea>
                    <div class="invalid-feedback-custom" data-error-for="description"></div>
                </div>

                <div class="mb-5">
                    <label for="cover_image" class="form-label">File Cover</label>
                    <input type="text" name="cover_image" id="cover_image" class="form-control" value="<?= e($coverImage) ?>" placeholder="contoh: balatro.jpg">
                    <p class="small text-secondary mt-2 mb-0">Simpan file di folder assets/img/games, lalu isi nama filenya di sini.</p>
                </div>

                <div class="row g-5">
                    <div class="col-md-6">
                        <label class="form-label">Genre</label>
                        <div class="checkbox-grid">
                            <?php foreach ($genres as $genre): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="genres[]" value="<?= e($genre['genre_id']) ?>" id="genre<?= e($genre['genre_id']) ?>" <?= in_array((int)$genre['genre_id'], $selectedGenres, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="genre<?= e($genre['genre_id']) ?>"><?= e($genre['genre_name']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="invalid-feedback-custom" data-error-for="genres"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Platform</label>
                        <div class="checkbox-grid">
                            <?php foreach ($platforms as $platform): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="platforms[]" value="<?= e($platform['platform_id']) ?>" id="platform<?= e($platform['platform_id']) ?>" <?= in_array((int)$platform['platform_id'], $selectedPlatforms, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="platform<?= e($platform['platform_id']) ?>"><?= e($platform['platform_name']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="invalid-feedback-custom" data-error-for="platforms"></div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-5">
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Game</button>
                    <button type="reset" class="btn btn-outline-light" id="resetFormBtn">Reset Form</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
