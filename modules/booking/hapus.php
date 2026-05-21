<?php 
include '../../config/database.php'; 
$id = $_GET['id'];

if(isset($_POST['konfirmasi'])){
    if($_POST['kode'] == "HAPUS"){
        // Mencatat log aktivitas
        mysqli_query($conn, "INSERT INTO t_log_aktivitas (keterangan) VALUES ('Data booking ID $id dihapus')");
        // Hapus data
        mysqli_query($conn, "DELETE FROM t_booking WHERE id_booking='$id'");
        header("Location: index.php");
    } else {
        echo "<script>alert('Kode verifikasi salah!'); window.history.back();</script>";
    }
}
?>
<form method="POST" class="container mt-5">
    <p>Masukkan kode konfirmasi <b>'HAPUS'</b> untuk menghapus data:</p>
    <input type="text" name="kode" class="form-control" required>
    <button type="submit" name="konfirmasi" class="btn btn-danger mt-2">Konfirmasi Hapus</button>
</form>