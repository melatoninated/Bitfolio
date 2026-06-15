<?php
require_once __DIR__ . '/config.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect($path) {
    header('Location: ' . url($path));
    exit;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function current_user_role() {
    if (!is_logged_in()) {
        return 'guest';
    }

    if (!isset($_SESSION['role'])) {
        global $conn;

        $userId = (int)current_user_id();
        $stmt = $conn->prepare('SELECT role FROM users WHERE user_id = ? LIMIT 1');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $_SESSION['role'] = $user['role'] ?? 'user';
    }

    return $_SESSION['role'];
}

function is_admin() {
    return is_logged_in() && current_user_role() === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        set_flash('warning', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        redirect('pages/login.php');
    }
}

function require_admin() {
    require_login();

    if (!is_admin()) {
        set_flash('danger', 'Akses ditolak. Hanya admin yang dapat mengelola data game.');
        redirect('pages/games.php');
    }
}

function current_username() {
    return $_SESSION['username'] ?? null;
}

function game_cover_url($coverImage) {
    $filename = basename(trim((string)($coverImage ?? '')));
    if ($filename === '') {
        return url('assets/img/game-poster-placeholder.svg');
    }

    return url('assets/img/games/' . $filename);
}

function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash() {
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function fetch_all_assoc($stmt) {
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_genres($conn) {
    $result = $conn->query('SELECT genre_id, genre_name FROM genres ORDER BY genre_name ASC');
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_platforms($conn) {
    $result = $conn->query('SELECT platform_id, platform_name FROM platforms ORDER BY platform_name ASC');
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
?>
