<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action == 'create') {
        // Proses Tambah Data
        $nama = $_POST['nama_pelanggaran'];
        $poin = $_POST['poin'];
        $deskripsi = $_POST['deskripsi'];

        $query = "INSERT INTO violations (nama_pelanggaran, poin, deskripsi) VALUES (?, ?, ?)";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sis", $nama, $poin, $deskripsi); // s=string, i=integer

        if ($stmt->execute()) {
            $_SESSION['success'] = "Jenis pelanggaran berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan data: " . $koneksi->error;
        }
        $stmt->close();
        header("Location: ../pages/data-pelanggaran.php");

    } elseif ($action == 'update') {
        // Proses Update Data
        $id = $_POST['id'];
        $nama = $_POST['nama_pelanggaran'];
        $poin = $_POST['poin'];
        $deskripsi = $_POST['deskripsi'];

        $query = "UPDATE violations SET nama_pelanggaran=?, poin=?, deskripsi=? WHERE id=?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sisi", $nama, $poin, $deskripsi, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Jenis pelanggaran berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui data: " . $koneksi->error;
        }
        $stmt->close();
        header("Location: ../pages/data-pelanggaran.php");
    }
}
exit();
?>