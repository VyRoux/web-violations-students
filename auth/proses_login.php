<?php
// auth/proses_login.php

require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';

// Cek apakah form sudah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query untuk mencari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User ditemukan
        $user = $result->fetch_assoc();

        // **PENTING: Verifikasi password**
        // Karena password di DB masih plain text, kita bandingkan langsung.
        // NANTI kita akan ubah ini menggunakan password_verify() untuk keamanan.
        if ($password === $user['password']) {
            // Password benar, buat session
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect ke dashboard
            redirect('../index.php');
        } else {
            // Password salah
            $_SESSION['error'] = "Password yang Anda masukkan salah!";
            redirect('login.php');
        }
    } else {
        // Username tidak ditemukan
        $_SESSION['error'] = "Username tidak terdaftar!";
        redirect('login.php');
    }
    $stmt->close();
} else {
    // Jika bukan metode POST, kembali ke halaman login
    redirect('login.php');
}
?>