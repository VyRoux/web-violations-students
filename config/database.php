<?php
// config/database.php

// Mengatur koneksi ke database MySQL
 $host = "localhost";       // Host database, biasanya localhost
 $user = "root";            // Username database MySQL, default XAMPP adalah 'root'
 $pass = "";                // Password database MySQL, default XAMPP adalah kosong
 $db_name = "db_pelanggaran"; // Nama database yang sudah kita buat

// Membuat koneksi dengan MySQLi
 $koneksi = new mysqli($host, $user, $pass, $db_name);

// Cek koneksi
if ($koneksi->connect_error) {
    // Jika koneksi gagal, hentikan script dan tampilkan pesan error
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}
?>