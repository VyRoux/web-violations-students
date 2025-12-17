<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';

if (!check_role('admin')) {
    redirect('../index.php');
}

// --- PROSES DELETE ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM violations WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Jenis pelanggaran berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data.";
    }
    $stmt->close();
    header("Location: data-pelanggaran.php");
    exit();
}

// Ambil semua data pelanggaran
 $query_pelanggaran = "SELECT * FROM violations ORDER BY nama_pelanggaran ASC";
 $result_pelanggaran = $koneksi->query($query_pelanggaran);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jenis Pelanggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/header.php'; ?>

    <div class="container mt-4">
        <h2>Jenis Pelanggaran</h2>
        <a href="tambah_pelanggaran_form.php" class="btn btn-primary mb-3">+ Tambah Jenis Pelanggaran</a>

        <!-- Tampilkan Pesan Sukses/Error -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Nama Pelanggaran</th>
                    <th>Poin</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_pelanggaran->num_rows > 0): ?>
                    <?php while ($row = $result_pelanggaran->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['nama_pelanggaran']; ?></td>
                        <td><?php echo $row['poin']; ?></td>
                        <td><?php echo $row['deskripsi']; ?></td>
                        <td>
                            <a href="edit_pelanggaran_form.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="data-pelanggaran.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data pelanggaran.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/footer.php'; ?>
</body>
</html>