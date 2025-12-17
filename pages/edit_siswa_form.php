<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';

// Ambil data siswa berdasarkan ID
if (!isset($_GET['id'])) {
    header('Location: data-siswa.php');
    exit();
}
 $id = $_GET['id'];
 $query = "SELECT * FROM students WHERE id = ?";
 $stmt = $koneksi->prepare($query);
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();
 $siswa = $result->fetch_assoc();

if (!$siswa) {
    echo "Data tidak ditemukan!";
    exit();
}
?>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/header.php'; ?>
<div class="container mt-4">
    <h2>Edit Siswa</h2>
    <form action="/pelanggaran-siswa/proses/proses_siswa.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" class="form-control" id="nis" name="nis" value="<?php echo $siswa['nis']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo $siswa['nama_lengkap']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input type="text" class="form-control" id="kelas" name="kelas" value="<?php echo $siswa['kelas']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="jurusan" class="form-label">Jurusan</label>
            <input type="text" class="form-control" id="jurusan" name="jurusan" value="<?php echo $siswa['jurusan']; ?>">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="data-siswa.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/footer.php'; ?>