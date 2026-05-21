<?php 
// 1. Koneksi & Header
include 'config/database.php'; 
include 'includes/header.php'; 

// 2. Logika Statistik
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM m_ruangan"));
$digunakan = mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT id_ruang FROM t_booking WHERE tanggal_rapat = CURDATE()"));
$tersedia = $total - $digunakan;
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Dashboard Monitoring</h3>
            <p class="text-secondary">Selamat datang kembali, admin. Berikut ringkasan ruangan hari ini.</p>
        </div>
        <div class="text-end">
            <span class="text-secondary"><?= date('d F Y') ?></span>
        </div>
    </div>
    
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card p-4 border-top border-4 border-primary shadow-sm">
                <p class="text-secondary mb-1 text-uppercase small fw-bold">Total Ruangan</p>
                <h2 class="fw-bold"><?= $total ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 border-top border-4 border-success shadow-sm">
                <p class="text-secondary mb-1 text-uppercase small fw-bold">Tersedia</p>
                <h2 class="fw-bold text-success"><?= $tersedia ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 border-top border-4 border-danger shadow-sm">
                <p class="text-secondary mb-1 text-uppercase small fw-bold">Digunakan</p>
                <h2 class="fw-bold text-danger"><?= $digunakan ?></h2>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Jadwal Rapat Hari Ini</h5>
        </div>
        <div class="card-body p-4">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-secondary">
                    <tr>
                        <th class="border-0">Waktu</th>
                        <th class="border-0">Ruangan</th>
                        <th class="border-0">Agenda</th>
                        <th class="border-0">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $q = mysqli_query($conn, "SELECT t_booking.*, m_ruangan.nama_ruangan FROM t_booking JOIN m_ruangan ON t_booking.id_ruang = m_ruangan.id_ruangan WHERE tanggal_rapat = CURDATE()");
                    if(mysqli_num_rows($q) > 0) {
                        while($d = mysqli_fetch_array($q)) { ?>
                        <tr>
                            <td class="fw-bold"><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
                            <td><span class="badge bg-light text-dark px-3 py-2"><?= $d['nama_ruangan'] ?></span></td>
                            <td><?= $d['agenda'] ?></td>
                            <td><span class="badge bg-danger text-white rounded-pill px-3">Sedang Digunakan</span></td>
                        </tr>
                    <?php } 
                    } else { ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada jadwal rapat hari ini.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>