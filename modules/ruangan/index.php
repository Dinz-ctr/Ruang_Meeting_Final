<?php 
include '../../config/database.php'; 
include '../../includes/header.php'; 
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Data Ruangan</h3>
            <p class="text-secondary">Daftar ruangan yang tersedia di kantor</p>
        </div>
        <a href="tambah.php" class="btn btn-primary px-4 shadow-sm py-2">
            + Tambah Ruangan
        </a>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-body p-4">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-secondary">
                    <tr>
                        <th class="border-0 ps-3">No</th>
                        <th class="border-0">Nama Ruangan</th>
                        <th class="border-0">Kapasitas</th>
                        <th class="border-0">Fasilitas</th>
                        <th class="border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    $q = mysqli_query($conn, "SELECT * FROM m_ruangan");
                    
                    if(mysqli_num_rows($q) > 0) {
                        while($d = mysqli_fetch_array($q)) { ?>
                        <tr>
                            <td class="ps-3 text-secondary"><?= $no++ ?></td>
                            <td class="fw-bold"><?= $d['nama_ruangan'] ?></td>
                            <td>
                                <span class="badge bg-light text-dark border border-secondary-subtle px-3 py-2 rounded-pill">
                                    <?= $d['kapasitas'] ?> Orang
                                </span>
                            </td>
                            <td class="text-secondary"><?= $d['fasilitas'] ?></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $d['id_ruangan'] ?>" class="btn btn-sm btn-outline-warning me-2">Edit</a>
                                <a href="hapus.php?id=<?= $d['id_ruangan'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus ruangan ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } 
                    } else { ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data ruangan.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>