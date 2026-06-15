<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Metode request tidak valid.');
    redirect('pages/games.php');
}

$gameId = (int)($_POST['id'] ?? 0);

if ($gameId <= 0) {
    set_flash('danger', 'ID game tidak valid.');
    redirect('pages/games.php');
}

$stmt = $conn->prepare('DELETE FROM games WHERE game_id = ?');
$stmt->bind_param('i', $gameId);

if ($stmt->execute()) {
    set_flash('success', 'Game berhasil dihapus. Data relasi ikut terhapus melalui ON DELETE CASCADE.');
} else {
    set_flash('danger', 'Game gagal dihapus.');
}

redirect('pages/games.php');
?>
