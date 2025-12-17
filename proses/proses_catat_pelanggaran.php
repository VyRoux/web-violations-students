<?php
// proses/proses_catat_pelanggaran.php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';

// Pastikan hanya admin yang bisa akses
if (!check_role('admin')) {
    header('Location: /pelanggaran-siswa/index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $student_id = $_POST['student_id'];
    $violation_id = $_POST['violation_id'];
    $tanggal = $_POST['tanggal_pelanggaran'];
    $waktu = $_POST['waktu_pelanggaran'];
    $pelapor = $_POST['pelapor']; // Sekarang ini otomatis terisi
    $keterangan = $_POST['keterangan'];

    // Query untuk menyimpan data
    $query = "INSERT INTO student_violations (student_id, violation_id, tanggal_pelanggaran, waktu_pelanggaran, pelapor, keterangan) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);

    // 'iissss' = integer, integer, string, string, string, string
    $stmt->bind_param("iissss", $student_id, $violation_id, $tanggal, $waktu, $pelapor, $keterangan);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pelanggaran berhasil dicatat!";
    } else {
        $_SESSION['error'] = "Gagal mencatat pelanggaran: " . $koneksi->error;
    }
    $stmt->close();
    $koneksi->close();

    // Redirect kembali ke form
    header('Location: /pelanggaran-siswa/pages/tambah-pelanggaran.php');
    exit();
}
?>