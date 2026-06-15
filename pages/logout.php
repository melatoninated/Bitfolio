<?php
require_once __DIR__ . '/../includes/functions.php';

session_unset();
session_destroy();
session_start();
set_flash('success', 'Logout berhasil.');
redirect('index.php');
?>
