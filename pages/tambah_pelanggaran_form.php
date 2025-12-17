<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/header.php'; ?>

<div class="container mt-4">
    <h2>Tambah Jenis Pelanggaran Baru</h2>
    <!-- PERHATIKAN BAGIAN INI: ACTION MENUNJUK KE PROSES_YANG BENAR -->
    <form action="/pelanggaran-siswa/proses/proses_pelanggaran.php" method="POST">
        <input type="hidden" name="action" value="create">
        <div class="mb-3">
            <label for="nama_pelanggaran" class="form-label">Nama Pelanggaran</label>
            <input type="text" class="form-control" id="nama_pelanggaran" name="nama_pelanggaran" required>
        </div>
        <div class="mb-3">
            <label for="poin" class="form-label">Poin</label>
            <input type="number" class="form-control" id="poin" name="poin" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/pelanggaran-siswa/pages/data-pelanggaran.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/footer.php'; ?>