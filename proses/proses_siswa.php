<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action == 'create') {
        // Proses Tambah Data
        $nis = $_POST['nis'];
        $nama = $_POST['nama_lengkap'];
        $kelas = $_POST['kelas'];
        $jurusan = $_POST['jurusan'];

        $query = "INSERT INTO students (nis, nama_lengkap, kelas, jurusan) VALUES (?, ?, ?, ?)";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("ssss", $nis, $nama, $kelas, $jurusan);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Data siswa berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan data: " . $koneksi->error;
        }
        $stmt->close();
        header("Location: ../pages/data-siswa.php");

    } elseif ($action == 'update') {
        // Proses Update Data
        $id = $_POST['id'];
        $nis = $_POST['nis'];
        $nama = $_POST['nama_lengkap'];
        $kelas = $_POST['kelas'];
        $jurusan = $_POST['jurusan'];

        $query = "UPDATE students SET nis=?, nama_lengkap=?, kelas=?, jurusan=? WHERE id=?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("ssssi", $nis, $nama, $kelas, $jurusan, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Data siswa berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui data: " . $koneksi->error;
        }
        $stmt->close();
        header("Location: ../pages/data-siswa.php");
    }
}
exit();
?>