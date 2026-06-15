<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Beranda';

$stats = [
    'games' => 0,
    'reviews' => 0,
    'users' => 0
];

$gameResult = $conn->query('SELECT COUNT(*) AS total FROM games');
$reviewResult = $conn->query('SELECT COUNT(*) AS total FROM reviews');
$userResult = $conn->query('SELECT COUNT(*) AS total FROM users');

if ($gameResult) { $stats['games'] = (int)$gameResult->fetch_assoc()['total']; }
if ($reviewResult) { $stats['reviews'] = (int)$reviewResult->fetch_assoc()['total']; }
if ($userResult) { $stats['users'] = (int)$userResult->fetch_assoc()['total']; }

$topGames = [];
$stmt = $conn->prepare('SELECT game_id, title, cover_image, genres, platforms, avg_rating, review_count FROM v_game_summary ORDER BY avg_rating DESC, review_count DESC LIMIT 3');
if ($stmt) {
    $stmt->execute();
    $topGames = fetch_all_assoc($stmt);
}

include __DIR__ . '/includes/header.php';
?>

<section class="landing-hero">
    <div class="container hero-inner">
        <div class="row align-items-center">
            <div class="col-xl-9">
                <p class="overline mb-3">Bitfolio game archive</p>
                <h1 class="display-2 fw-bold text-white hero-title mb-4">Track the games worth remembering.</h1>
                <p class="hero-copy mb-4">Track your backlog, rate every journey, and keep the worlds you love in one quiet cinematic shelf.</p>
                <div class="d-flex flex-column flex-sm-row gap-3 hero-actions">
                    <a href="<?= e(url('pages/games.php')) ?>" class="btn btn-primary btn-lg">Explore Catalog</a>
                    <?php if (!is_logged_in()): ?>
                        <a href="<?= e(url('pages/register.php')) ?>" class="btn btn-outline-light btn-lg">Start Logging</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container section-block">
    <div class="section-heading narrow-heading">
        <p class="overline mb-2">Bitfolio advantage</p>
        <h2 class="display-6 fw-bold text-white mb-0">A calmer way to organize every run, raid, quest, and replay.</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-panel h-100">
                <div>
                    <span class="feature-number">01</span>
                    <h5 class="mt-4">Review with memory</h5>
                    <p class="text-secondary">Simpan rating dan catatan singkat agar setiap game punya konteks, bukan cuma angka.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-panel h-100">
                <div>
                    <span class="feature-number">02</span>
                    <h5 class="mt-4">Catalog without noise</h5>
                    <p class="text-secondary">Cari berdasarkan judul, genre, atau platform dengan layout yang tetap ringan untuk dibaca.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-panel h-100">
                <div>
                    <span class="feature-number">03</span>
                    <h5 class="mt-4">Backlog that breathes</h5>
                    <p class="text-secondary">Kelompokkan status seperti played, playing, wishlist, backlog, dan dropped tanpa terasa berantakan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ranking-section">
    <div class="container">
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-7">
                <p class="overline mb-2">Top shelf</p>
                <h2 class="display-6 fw-bold text-white mb-0">The highest rated entries right now.</h2>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-4"><div class="stat-tile"><strong><?= e($stats['games']) ?></strong><span>Game</span></div></div>
                    <div class="col-4"><div class="stat-tile"><strong><?= e($stats['reviews']) ?></strong><span>Review</span></div></div>
                    <div class="col-4"><div class="stat-tile"><strong><?= e($stats['users']) ?></strong><span>User</span></div></div>
                </div>
            </div>
        </div>
        <?php if (!empty($topGames)): ?>
            <div class="ranking-list mb-4">
                <?php foreach ($topGames as $index => $game): ?>
                    <div class="rank-row">
                        <span class="rank-number"><?= e($index + 1) ?></span>
                        <div class="min-w-0">
                            <h3 class="h6 mb-1"><?= e($game['title']) ?></h3>
                            <p class="small text-secondary mb-0"><?= e($game['genres']) ?></p>
                        </div>
                        <span class="rating-pill">Rating <?= e($game['avg_rating']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Game Rating Tertinggi</h2>
            <a href="<?= e(url('pages/games.php')) ?>" class="btn btn-sm btn-outline-light">Lihat Semua</a>
        </div>
        <div class="row g-3">
            <?php foreach ($topGames as $game): ?>
                <div class="col-md-4 game-item">
                    <div>
                        <a href="<?= e(url('pages/game_detail.php?id=' . $game['game_id'])) ?>" class="d-block poster-link">
                            <img class="img-fluid rounded-2 game-poster" src="<?= e(game_cover_url($game['cover_image'])) ?>" alt="<?= e($game['title']) ?> poster">
                        </a>
                        <h3 class="game-title"><?= e($game['title']) ?></h3>
                        <p class="small mb-1"><span class="star-rating">&#9733;</span> <?= e($game['avg_rating']) ?></p>
                        <p class="game-meta mb-0"><?= e($game['genres']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
