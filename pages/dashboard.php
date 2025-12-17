<?php
// pages/dashboard.php
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/pelanggaran-siswa/includes/functions.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<?php if (check_role('admin')): ?>
    <!-- DASHBOARD ADMIN - VERSI DINAMIS -->
    <div class="alert alert-primary" role="alert">
        Selamat datang, Admin! Gunakan menu di atas untuk mengelola data.
    </div>

    <?php
    // --- Hitung Total Siswa ---
    $query_total_siswa = "SELECT COUNT(*) as total FROM students";
    $result_total_siswa = $koneksi->query($query_total_siswa);
    $total_siswa = $result_total_siswa->fetch_assoc()['total'];

    // --- Hitung Total Jenis Pelanggaran ---
    $query_total_pelanggaran = "SELECT COUNT(*) as total FROM violations";
    $result_total_pelanggaran = $koneksi->query($query_total_pelanggaran);
    $total_jenis_pelanggaran = $result_total_pelanggaran->fetch_assoc()['total'];

    // --- Hitung Pelanggaran Hari Ini ---
    $hari_ini = date('Y-m-d');
    $query_pelanggaran_hari_ini = "SELECT COUNT(*) as total FROM student_violations WHERE tanggal_pelanggaran = ?";
    $stmt = $koneksi->prepare($query_pelanggaran_hari_ini);
    $stmt->bind_param("s", $hari_ini);
    $stmt->execute();
    $result_pelanggaran_hari_ini = $stmt->get_result();
    $total_pelanggaran_hari_ini = $result_pelanggaran_hari_ini->fetch_assoc()['total'];
    $stmt->close();
    ?>

    <h4>Statistik Data:</h4>
    <ul>
        <li>Total Siswa: <strong><?php echo $total_siswa; ?></strong> orang</li>
        <li>Jenis Pelanggaran: <strong><?php echo $total_jenis_pelanggaran; ?></strong> jenis</li>
        <li>Pelanggaran Hari Ini (<?php echo date('d-m-Y'); ?>): <strong><?php echo $total_pelanggaran_hari_ini; ?></strong> kasus</li>
    </ul>

<?php elseif (check_role('siswa')): ?>
    <!-- DASHBOARD SISWA - VERSI DINAMIS -->
    <?php
    // Ambil data siswa yang sedang login
    $user_id = $_SESSION['user_id'];
    $query_user = "SELECT s.* FROM students s JOIN users u ON s.id = u.student_id WHERE u.id = ?";
    $stmt = $koneksi->prepare($query_user);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result_user = $stmt->get_result();
    $siswa = $result_user->fetch_assoc();
    $stmt->close();

    // Ambil riwayat pelanggarannya
    $student_id = $siswa['id'];
    $query_riwayat = "
        SELECT sv.tanggal_pelanggaran, v.nama_pelanggaran, v.poin, sv.pelapor
        FROM student_violations sv
        JOIN violations v ON sv.violation_id = v.id
        WHERE sv.student_id = ?
        ORDER BY sv.tanggal_pelanggaran DESC
    ";
    $stmt = $koneksi->prepare($query_riwayat);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result_riwayat = $stmt->get_result();
    ?>

    <div class="alert alert-info" role="alert">
        <h4 class="alert-heading">Selamat Datang, <?php echo $siswa['nama_lengkap']; ?>!</h4>
        <p>Kelas: <?php echo $siswa['kelas']; ?> | Jurusan: <?php echo $siswa['jurusan']; ?></p>
        <hr>
        <p class="mb-0">Di bawah ini adalah riwayat pelanggaran yang telah Anda lakukan. Tetap disiplin ya!</p>
    </div>

    <h4>Riwayat Pelanggaran Anda:</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggaran</th>
                <th>Poin</th>
                <th>Pelapor</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_riwayat->num_rows > 0): ?>
                <?php while ($row = $result_riwayat->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d-m-Y', strtotime($row['tanggal_pelanggaran'])); ?></td>
                    <td><?php echo $row['nama_pelanggaran']; ?></td>
                    <td><?php echo $row['poin']; ?></td>
                    <td><?php echo $row['pelapor']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Anda belum memiliki catatan pelanggaran. Pertahankan!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php $stmt->close(); ?>
<?php endif; ?>

<?php $koneksi->close(); ?>