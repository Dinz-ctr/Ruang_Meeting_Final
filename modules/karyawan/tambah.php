<?php 
include '../../config/database.php'; 
include '../../includes/header.php';

if(isset($_POST['simpan'])){
    $nik = $_POST['nik'];
    $nama = $_POST['nama_karyawan'];
    $divisi = $_POST['divisi'];

    // Validasi agar NIK tidak ganda
    $cek = mysqli_query($conn, "SELECT * FROM m_karyawan WHERE nik='$nik'");
    if(mysqli_num_rows($cek) > 0){
        echo "<div class='alert alert-danger'>Error: NIK sudah terdaftar!</div>";
    } else {
        mysqli_query($conn, "INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES ('$nik', '$nama', '$divisi')");
        echo "<script>window.location='index.php';</script>";
    }
}
?>

<div class="container mt-4">
    <h3>Tambah Karyawan</h3>
    <form method="POST">
        <div class="mb-3">
            <label>NIK</label>
            <input type="text" name="nik" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Divisi</label>
            <input type="text" name="divisi" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan Karyawan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>