<?php include '../../config/database.php'; include '../../includes/header.php'; 
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO m_ruangan (nama_ruangan, kapasitas, fasilitas) VALUES ('$_POST[nama]', '$_POST[kapasitas]', '$_POST[fasilitas]')");
    echo "<script>alert('Ruangan berhasil ditambah!'); window.location='index.php';</script>";
}
?>

<div class="container py-5">
    <div class="card shadow border-0 mx-auto" style="max-width: 500px; border-radius: 20px;">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-4 text-center">Tambah Ruangan</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Ruangan</label>
                    <input type="text" name="nama" class="form-control form-control-lg" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control form-control-lg" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="3" placeholder="Contoh: AC, Proyektor, Wifi"></textarea>
                </div>
                <button type="submit" name="simpan" class="btn btn-primary w-100 btn-lg mt-3">Simpan Ruangan</button>
                <a href="index.php" class="btn btn-link w-100 text-decoration-none mt-2">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>