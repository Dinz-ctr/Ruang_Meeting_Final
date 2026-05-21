<?php include '../../config/database.php'; include '../../includes/header.php';
$d = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM m_ruangan WHERE id_ruangan='$_GET[id]'"));
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE m_ruangan SET nama_ruangan='$_POST[nama]', kapasitas='$_POST[kapasitas]', fasilitas='$_POST[fasilitas]' WHERE id_ruangan='$_GET[id]'");
    echo "<script>alert('Update Berhasil!'); window.location='index.php';</script>";
}
?>

<div class="container py-5">
    <div class="card shadow border-0 mx-auto" style="max-width: 500px; border-radius: 20px;">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-4 text-center">Edit Ruangan</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Ruangan</label>
                    <input type="text" name="nama" class="form-control form-control-lg" value="<?=$d['nama_ruangan']?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control form-control-lg" value="<?=$d['kapasitas']?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="3"><?=$d['fasilitas']?></textarea>
                </div>
                <button type="submit" name="update" class="btn btn-warning w-100 btn-lg mt-3 text-white">Update Data</button>
            </form>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>