<?php
// auth/logout.php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';

// Hancurkan semua session
session_destroy();

// Redirect ke halaman login
redirect('login.php');
?>