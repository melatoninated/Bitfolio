<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$page_title = 'Edit Game';

$gameId = (int)($_GET['id'] ?? 0);
if ($gameId <= 0) {
    set_flash('danger', 'ID game tidak valid.');
    redirect('pages/games.php');
}

$stmt = $conn->prepare('SELECT game_id, title, description, cover_image FROM games WHERE game_id = ? LIMIT 1');
$stmt->bind_param('i', $gameId);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

if (!$game) {
    set_flash('danger', 'Game tidak ditemukan.');
    redirect('pages/games.php');
}

$genres = get_genres($conn);
$platforms = get_platforms($conn);

$genreStmt = $conn->prepare('SELECT genre_id FROM game_genres WHERE game_id = ?');
$genreStmt->bind_param('i', $gameId);
$genreStmt->execute();
$selectedGenres = array_map('intval', array_column(fetch_all_assoc($genreStmt), 'genre_id'));

$platformStmt = $conn->prepare('SELECT platform_id FROM game_platforms WHERE game_id = ?');
$platformStmt->bind_param('i', $gameId);
$platformStmt->execute();
$selectedPlatforms = array_map('intval', array_column(fetch_all_assoc($platformStmt), 'platform_id'));

$errors = [];
$title = $game['title'];
$description = $game['description'];
$coverImage = $game['cover_image'];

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
            $updateStmt = $conn->prepare('UPDATE games SET title = ?, description = ?, cover_image = ? WHERE game_id = ?');
            $updateStmt->bind_param('sssi', $title, $description, $coverImage, $gameId);
            $updateStmt->execute();

            $deleteGenre = $conn->prepare('DELETE FROM game_genres WHERE game_id = ?');
            $deleteGenre->bind_param('i', $gameId);
            $deleteGenre->execute();

            $deletePlatform = $conn->prepare('DELETE FROM game_platforms WHERE game_id = ?');
            $deletePlatform->bind_param('i', $gameId);
            $deletePlatform->execute();

            $insertGenre = $conn->prepare('INSERT INTO game_genres (game_id, genre_id) VALUES (?, ?)');
            foreach ($selectedGenres as $genreId) {
                $insertGenre->bind_param('ii', $gameId, $genreId);
                $insertGenre->execute();
            }

            $insertPlatform = $conn->prepare('INSERT INTO game_platforms (game_id, platform_id) VALUES (?, ?)');
            foreach ($selectedPlatforms as $platformId) {
                $insertPlatform->bind_param('ii', $gameId, $platformId);
                $insertPlatform->execute();
            }

            $conn->commit();
            set_flash('success', 'Data game berhasil diperbarui.');
            redirect('pages/games.php');
        } catch (Throwable $e) {
            $conn->rollback();
            $errors[] = 'Gagal memperbarui game: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="container page-section">
    <div class="row g-5">
        <div class="col-lg-4">
            <p class="overline mb-2">Update entry</p>
            <h1 class="display-5 fw-bold text-white mb-3">Edit Game</h1>
            <p class="text-secondary">Perbarui judul, deskripsi, genre, dan platform game ini.</p>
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

            <form method="POST" id="editGameForm" novalidate class="editorial-rule pt-3">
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
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                    <a href="<?= e(url('pages/games.php')) ?>" class="btn btn-outline-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
