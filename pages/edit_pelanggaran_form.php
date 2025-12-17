<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';

if (!isset($_GET['id'])) {
    header('Location: data-pelanggaran.php');
    exit();
}
 $id = $_GET['id'];
 $query = "SELECT * FROM violations WHERE id = ?";
 $stmt = $koneksi->prepare($query);
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();
 $pelanggaran = $result->fetch_assoc();

if (!$pelanggaran) {
    echo "Data tidak ditemukan!";
    exit();
}
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/header.php'; ?>
<div class="container mt-4">
    <h2>Edit Jenis Pelanggaran</h2>
    <form action="/pelanggaran-siswa/proses/proses_pelanggaran.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $pelanggaran['id']; ?>">
        <div class="mb-3">
            <label for="nama_pelanggaran" class="form-label">Nama Pelanggaran</label>
            <input type="text" class="form-control" id="nama_pelanggaran" name="nama_pelanggaran" value="<?php echo $pelanggaran['nama_pelanggaran']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="poin" class="form-label">Poin</label>
            <input type="number" class="form-control" id="poin" name="poin" value="<?php echo $pelanggaran['poin']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo $pelanggaran['deskripsi']; ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="data-pelanggaran.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/footer.php'; ?>