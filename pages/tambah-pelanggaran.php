<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';

if (!check_role('admin')) {
    header('Location: /pelanggaran-siswa/index.php');
    exit();
}

 $students = [];
 $query_students = "SELECT id, nis, nama_lengkap FROM students ORDER BY nama_lengkap ASC";
 $result_students = $koneksi->query($query_students);
while ($row = $result_students->fetch_assoc()) {
    $students[] = $row;
}

 $violations = [];
 $query_violations = "SELECT id, nama_pelanggaran, poin FROM violations ORDER BY nama_pelanggaran ASC";
 $result_violations = $koneksi->query($query_violations);
while ($row = $result_violations->fetch_assoc()) {
    $violations[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catat Pelanggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/header.php'; ?>

    <div class="container mt-4">
        <h2>Catat Pelanggaran Siswa</h2>
        <p>Isi form di bawah ini untuk mencatat pelanggaran yang telah dilakukan siswa.</p>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <!-- PERHATIKAN BAGIAN INI. INI SUDAH BENAR. -->
        <form action="/pelanggaran-siswa/proses/proses_catat_pelanggaran.php" method="POST">
            <div class="mb-3">
                <label for="student_id" class="form-label">Pilih Siswa</label>
                <select class="form-select" id="student_id" name="student_id" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?php echo $student['id']; ?>"><?php echo $student['nama_lengkap'] . ' (' . $student['nis'] . ')'; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="violation_id" class="form-label">Jenis Pelanggaran</label>
                <select class="form-select" id="violation_id" name="violation_id" required>
                    <option value="">-- Pilih Pelanggaran --</option>
                    <?php foreach ($violations as $violation): ?>
                        <option value="<?php echo $violation['id']; ?>"><?php echo $violation['nama_pelanggaran'] . ' (' . $violation['poin'] . ' poin)'; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tanggal_pelanggaran" class="form-label">Tanggal Pelanggaran</label>
                    <input type="date" class="form-control" id="tanggal_pelanggaran" name="tanggal_pelanggaran" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="waktu_pelanggaran" class="form-label">Waktu Pelanggaran</label>
                    <input type="time" class="form-control" id="waktu_pelanggaran" name="waktu_pelanggaran">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Pelapor (Guru)</label>
                <input type="text" class="form-control" value="<?php echo $_SESSION['username']; ?>" readonly>
                <input type="hidden" name="pelapor" value="<?php echo $_SESSION['username']; ?>">
                <small class="form-text text-muted">Pelapor adalah admin yang sedang login.</small>
            </div>
            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Jelaskan kejadian secara singkat..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Catatan</button>
            <a href="/pelanggaran-siswa/index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>

    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/footer.php'; ?>
</body>
</html>