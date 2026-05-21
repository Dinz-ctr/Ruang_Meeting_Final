<?php 
include '../../config/database.php'; 
include '../../includes/header.php'; 
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Data Peminjaman Ruangan</h3>
            <p class="text-secondary">Daftar booking ruangan yang aktif</p>
        </div>
        <a href="tambah.php" class="btn btn-primary px-4 shadow-sm py-2">
            + Tambah Peminjaman
        </a>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-body p-4">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-secondary">
                    <tr>
                        <th class="border-0 ps-3">No</th>
                        <th class="border-0">Tanggal</th>
                        <th class="border-0">Waktu</th>
                        <th class="border-0">Ruangan</th>
                        <th class="border-0">Peminjam</th>
                        <th class="border-0">Agenda</th>
                        <th class="border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    // Query JOIN untuk menampilkan data lengkap
                    $q = mysqli_query($conn, "SELECT t_booking.*, m_ruangan.nama_ruangan, m_karyawan.nama_karyawan 
                                             FROM t_booking 
                                             JOIN m_ruangan ON t_booking.id_ruang = m_ruangan.id_ruangan
                                             JOIN m_karyawan ON t_booking.id_karyawan = m_karyawan.id_karyawan");
                    
                    if(mysqli_num_rows($q) > 0) {
                        while($d = mysqli_fetch_array($q)) { ?>
                        <tr>
                            <td class="ps-3 text-secondary"><?= $no++ ?></td>
                            <td class="fw-bold"><?= $d['tanggal_rapat'] ?></td>
                            <td><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
                            <td>
                                <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                                    <?= $d['nama_ruangan'] ?>
                                </span>
                            </td>
                            <td><?= $d['nama_karyawan'] ?></td>
                            <td><?= $d['agenda'] ?></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $d['id_booking'] ?>" class="btn btn-sm btn-outline-warning me-2">Edit</a>
                                <a href="hapus.php?id=<?= $d['id_booking'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } 
                    } else { ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data peminjaman.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>