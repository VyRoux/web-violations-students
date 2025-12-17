<?php
// includes/header.php
require_once 'functions.php'; // Panggil fungsi untuk cek session
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pelanggaran Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/pelanggaran-siswa/index.php">SisPelang</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if (check_role('admin')): ?>
                        <li class="nav-item"><a class="nav-link" href="/pelanggaran-siswa/index.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pelanggaran-siswa/pages/data-siswa.php">Data Siswa</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pelanggaran-siswa/pages/data-pelanggaran.php">Jenis Pelanggaran</a></li>
                        <li class="nav-item"><a class="nav-link" href="/pelanggaran-siswa/pages/tambah-pelanggaran.php">Catat Pelanggaran</a></li>
                    <?php endif; ?>
                    <?php if (check_role('siswa')): ?>
                        <li class="nav-item"><a class="nav-link" href="/pelanggaran-siswa/index.php">Riwayat Saya</a></li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="navbar-text me-3">User: <strong><?php echo $_SESSION['username']; ?></strong></span>
                    </li>
                    <li class="nav-item">
                        <!-- INI LINK YANG DIPERBAIKI -->
                        <a class="btn btn-outline-danger btn-sm" href="/pelanggaran-siswa/auth/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">