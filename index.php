<?php
// index.php - Router Utama

require_once 'includes/functions.php';

// Jika user belum login, arahkan ke halaman login
if (!is_logged_in()) {
    redirect('auth/login.php');
}

// Jika sudah login, tampilkan dashboard
// Nanti kita akan buat halaman dashboard yang dinamis
require_once 'includes/header.php';
require_once 'pages/dashboard.php'; // Akan kita buat di langkah 3
require_once 'includes/footer.php';
?>