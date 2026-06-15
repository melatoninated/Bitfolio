<?php
require_once __DIR__ . '/../includes/auth.php';
$page_title = 'Daftar Game';

$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;
$like = '%' . $search . '%';

$countSql = 'SELECT COUNT(*) AS total FROM v_game_summary WHERE title LIKE ? OR genres LIKE ? OR platforms LIKE ?';
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param('sss', $like, $like, $like);
$countStmt->execute();
$totalRows = (int)$countStmt->get_result()->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($totalRows / $perPage));

$sql = 'SELECT game_id, title, description, cover_image, genres, platforms, avg_rating, review_count
        FROM v_game_summary
        WHERE title LIKE ? OR genres LIKE ? OR platforms LIKE ?
        ORDER BY avg_rating DESC, title ASC
        LIMIT ? OFFSET ?';
$stmt = $conn->prepare($sql);
$stmt->bind_param('sssii', $like, $like, $like, $perPage, $offset);
$stmt->execute();
$games = fetch_all_assoc($stmt);

include __DIR__ . '/../includes/header.php';
?>

<section class="container page-section">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <p class="overline mb-2">Catalog shelf</p>
            <h1 class="h2 fw-bold mb-1">Daftar Game</h1>
            <p class="text-secondary mb-0">Telusuri koleksi berdasarkan judul, genre, atau platform.</p>
        </div>
        <?php if (is_admin()): ?>
            <a href="<?= e(url('pages/game_create.php')) ?>" class="btn btn-primary fw-semibold">Tambah Game</a>
        <?php endif; ?>
    </div>

    <form class="search-panel mb-5" method="GET">
        <div class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="searchInput" class="form-label">Search catalog</label>
                <input type="text" class="form-control search-input" name="search" id="searchInput" placeholder="Cari judul, genre, atau platform..." value="<?= e($search) ?>">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-outline-light" type="submit">Cari</button>
            </div>
        </div>
        <p class="small text-secondary mt-3 mb-0" id="searchHint">Menampilkan <?= e(count($games)) ?> dari <?= e($totalRows) ?> data.</p>
    </form>

    <?php if (empty($games)): ?>
        <div class="alert alert-info">Tidak ada game yang sesuai dengan pencarian.</div>
    <?php else: ?>
        <div class="row game-grid">
            <?php foreach ($games as $game): ?>
                <div class="col-6 col-md-4 col-xl-3 game-item">
                    <a href="<?= e(url('pages/game_detail.php?id=' . $game['game_id'])) ?>" class="d-block poster-link">
                        <img class="img-fluid rounded-2 game-poster" src="<?= e(game_cover_url($game['cover_image'])) ?>" alt="<?= e($game['title']) ?> poster">
                    </a>
                    <h2 class="game-title"><?= e($game['title']) ?></h2>
                    <p class="small mb-1"><span class="star-rating">&#9733;</span> <?= e($game['avg_rating']) ?> <span class="text-secondary">/ <?= e($game['review_count']) ?> review</span></p>
                    <p class="game-meta mb-2"><?= e($game['genres']) ?></p>
                    <div class="d-flex flex-wrap gap-3 small game-actions">
                        <a href="<?= e(url('pages/game_detail.php?id=' . $game['game_id'])) ?>">Detail</a>
                        <?php if (is_admin()): ?>
                            <a href="<?= e(url('pages/game_edit.php?id=' . $game['game_id'])) ?>">Edit</a>
                            <form method="POST" action="<?= e(url('pages/game_delete.php')) ?>" class="delete-form d-inline">
                                <input type="hidden" name="id" value="<?= e($game['game_id']) ?>">
                                <button type="submit" class="link-danger bg-transparent border-0 p-0 small">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <nav class="mt-4" aria-label="Pagination daftar game">
        <ul class="pagination justify-content-center flex-wrap">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
