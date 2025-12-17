<?php
// includes/functions.php

// Memulai session pada setiap halaman yang meng-include file ini
session_start();

// Fungsi untuk mengecek apakah user sudah login
function is_logged_in() {
    // Cek apakah session 'login' bernilai true
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

// Fungsi untuk mengecek role user
function check_role($role) {
    // Cek apakah session 'role' sesuai dengan role yang diinginkan
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Fungsi untuk melakukan redirect dan menghentikan script
function redirect($url) {
    header("Location: " . $url);
    exit();
}
?>