<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/header.php'; ?>
<div class="container mt-4">
    <h2>Tambah Siswa Baru</h2>
    <form action="/pelanggaran-siswa/proses/proses_siswa.php" method="POST">
        <input type="hidden" name="action" value="create">
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" class="form-control" id="nis" name="nis" required>
        </div>
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
        </div>
        <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input type="text" class="form-control" id="kelas" name="kelas" required>
        </div>
        <div class="mb-3">
            <label for="jurusan" class="form-label">Jurusan</label>
            <input type="text" class="form-control" id="jurusan" name="jurusan">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="data-siswa.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/footer.php'; ?>