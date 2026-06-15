<?php
require_once __DIR__ . '/../includes/auth.php';
$page_title = 'Detail Game';

$gameId = (int)($_GET['id'] ?? 0);
if ($gameId <= 0) {
    set_flash('danger', 'ID game tidak valid.');
    redirect('pages/games.php');
}

$stmt = $conn->prepare('SELECT * FROM v_game_summary WHERE game_id = ? LIMIT 1');
$stmt->bind_param('i', $gameId);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();

if (!$game) {
    set_flash('danger', 'Game tidak ditemukan.');
    redirect('pages/games.php');
}

$statusOptions = [
    'played' => 'Played',
    'playing' => 'Playing',
    'wishlist' => 'Wishlist',
    'backlog' => 'Backlog',
    'dropped' => 'Dropped'
];
$reviewErrors = [];
$selectedStatus = '';
$rating = '';
$reviewText = '';
$userId = (int)current_user_id();

if (!is_admin()) {
    $statusStmt = $conn->prepare('SELECT status FROM user_game_status WHERE user_id = ? AND game_id = ? LIMIT 1');
    $statusStmt->bind_param('ii', $userId, $gameId);
    $statusStmt->execute();
    $existingStatus = $statusStmt->get_result()->fetch_assoc();
    $selectedStatus = $existingStatus['status'] ?? '';

    $userReviewStmt = $conn->prepare('SELECT rating, review_text FROM reviews WHERE user_id = ? AND game_id = ? LIMIT 1');
    $userReviewStmt->bind_param('ii', $userId, $gameId);
    $userReviewStmt->execute();
    $existingReview = $userReviewStmt->get_result()->fetch_assoc();
    if ($existingReview) {
        $rating = $existingReview['rating'];
        $reviewText = $existingReview['review_text'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_log_review') {
    if (is_admin()) {
        set_flash('warning', 'Admin mengelola katalog. Gunakan akun user untuk log dan review game.');
        redirect('pages/game_detail.php?id=' . $gameId);
    }

    $selectedStatus = $_POST['status'] ?? '';
    $rating = trim($_POST['rating'] ?? '');
    $reviewText = trim($_POST['review_text'] ?? '');
    $ratingValue = (float)$rating;
    $hasReviewInput = $rating !== '' || $reviewText !== '';

    if (!array_key_exists($selectedStatus, $statusOptions)) {
        $reviewErrors[] = 'Pilih status game terlebih dahulu.';
    }
    if ($hasReviewInput) {
        if ($rating === '' || $ratingValue < 1 || $ratingValue > 10) {
            $reviewErrors[] = 'Rating harus berada di antara 1 sampai 10.';
        }
        if (strlen($reviewText) < 10) {
            $reviewErrors[] = 'Review minimal 10 karakter.';
        }
    }

    if (empty($reviewErrors)) {
        $conn->begin_transaction();
        try {
            $statusUpsert = $conn->prepare('INSERT INTO user_game_status (user_id, game_id, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = VALUES(status)');
            $statusUpsert->bind_param('iis', $userId, $gameId, $selectedStatus);
            $statusUpsert->execute();

            if ($hasReviewInput) {
                $reviewUpsert = $conn->prepare('INSERT INTO reviews (user_id, game_id, rating, review_text) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), review_text = VALUES(review_text), created_at = CURRENT_TIMESTAMP');
                $reviewUpsert->bind_param('iids', $userId, $gameId, $ratingValue, $reviewText);
                $reviewUpsert->execute();
            }

            $conn->commit();
            set_flash('success', $hasReviewInput ? 'Log dan review game berhasil disimpan.' : 'Log game berhasil disimpan.');
            redirect('pages/game_detail.php?id=' . $gameId);
        } catch (Throwable $e) {
            $conn->rollback();
            $reviewErrors[] = 'Gagal menyimpan log dan review: ' . $e->getMessage();
        }
    }
}

$reviewStmt = $conn->prepare('SELECT r.rating, r.review_text, r.created_at, u.username,
    COUNT(rl.user_id) AS total_likes
    FROM reviews r
    JOIN users u ON r.user_id = u.user_id
    LEFT JOIN review_likes rl ON r.review_id = rl.review_id
    WHERE r.game_id = ?
    GROUP BY r.review_id, r.rating, r.review_text, r.created_at, u.username
    ORDER BY r.created_at DESC');
$reviewStmt->bind_param('i', $gameId);
$reviewStmt->execute();
$reviews = fetch_all_assoc($reviewStmt);

include __DIR__ . '/../includes/header.php';
?>

<section class="container page-section">
    <div class="row g-5 align-items-start">
        <div class="col-md-5 col-lg-4">
            <img class="img-fluid rounded-2 game-poster" src="<?= e(game_cover_url($game['cover_image'])) ?>" alt="<?= e($game['title']) ?> poster">
        </div>
        <div class="col-md-7 col-lg-8">
            <p class="overline mb-2">Game file</p>
            <h1 class="display-5 fw-bold text-white mb-3"><?= e($game['title']) ?></h1>
            <p class="lead text-secondary mb-4"><?= e($game['description']) ?></p>
            <p class="fs-5 mb-4"><span class="star-rating">&#9733;</span> <?= e($game['avg_rating']) ?> <span class="text-secondary">/ <?= e($game['review_count']) ?> review</span></p>
            <div class="detail-list">
                <div>
                    <span>Genre</span>
                    <strong><?= e($game['genres']) ?></strong>
                </div>
                <div>
                    <span>Platform</span>
                    <strong><?= e($game['platforms']) ?></strong>
                </div>
            </div>
            <div class="d-flex gap-3 flex-wrap mt-4">
                <?php if (is_admin()): ?>
                    <a href="<?= e(url('pages/game_edit.php?id=' . $game['game_id'])) ?>" class="btn btn-primary">Edit Game</a>
                <?php endif; ?>
                <a href="<?= e(url('pages/games.php')) ?>" class="btn btn-outline-light">Kembali</a>
            </div>
        </div>
    </div>

    <?php if (!is_admin()): ?>
        <div class="row mt-5 pt-5 editorial-rule" id="log-review">
            <div class="col-lg-4">
                <p class="overline mb-2">Your entry</p>
                <h2 class="display-6 fw-bold text-white">Log this game</h2>
                <p class="text-secondary">Simpan status game. Tambahkan rating dan review jika ingin memberi masukan.</p>
            </div>
            <div class="col-lg-8">
                <?php if (!empty($reviewErrors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($reviewErrors as $error): ?>
                            <div><?= e($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="reviewForm" novalidate class="editorial-rule pt-3">
                    <input type="hidden" name="action" value="save_log_review">

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="">Pilih status</option>
                                <?php foreach ($statusOptions as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $selectedStatus === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback-custom" data-error-for="status"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="rating" class="form-label">Rating 1-10</label>
                            <input type="number" name="rating" id="rating" class="form-control" min="1" max="10" step="0.1" value="<?= e($rating) ?>">
                            <div class="invalid-feedback-custom" data-error-for="rating"></div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="review_text" class="form-label">Review</label>
                        <textarea name="review_text" id="review_text" rows="5" class="form-control"><?= e($reviewText) ?></textarea>
                        <div class="invalid-feedback-custom" data-error-for="review_text"></div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                        <button type="submit" class="btn btn-primary fw-semibold">Simpan Log / Review</button>
                        <p class="small text-secondary align-self-center mb-0">Rating dan review opsional, tetapi harus lengkap jika diisi.</p>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <div class="row mt-5 pt-5 editorial-rule">
        <div class="col-lg-4">
            <p class="overline mb-2">From players</p>
            <h2 class="display-6 fw-bold text-white">Reviews</h2>
        </div>
        <div class="col-lg-8">
            <?php if (empty($reviews)): ?>
                <div class="alert alert-info">Belum ada review untuk game ini.</div>
            <?php else: ?>
                <div class="vstack gap-4">
                    <?php foreach ($reviews as $review): ?>
                        <article class="editorial-rule pt-3">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <strong><?= e($review['username']) ?></strong>
                                    <p class="small text-secondary mb-2"><?= e(date('d M Y', strtotime($review['created_at']))) ?></p>
                                </div>
                                <span class="star-rating">&#9733; <?= e($review['rating']) ?></span>
                            </div>
                            <p class="mb-2"><?= e($review['review_text']) ?></p>
                            <span class="small text-secondary"><?= e($review['total_likes']) ?> likes</span>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
