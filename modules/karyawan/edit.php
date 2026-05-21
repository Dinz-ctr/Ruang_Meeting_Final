<?php 
include '../../config/database.php'; 
include '../../includes/header.php';

// 1. Cek apakah ID ada di URL
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Karyawan tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// 2. Ambil data lama agar bisa ditampilkan di input form
$query = mysqli_query($conn, "SELECT * FROM m_karyawan WHERE id_karyawan='$id'");
$d = mysqli_fetch_array($query);

// 3. Proses Update
if(isset($_POST['update'])){
    $nik = $_POST['nik'];
    $nama = $_POST['nama_karyawan'];
    $divisi = $_POST['divisi'];

    $sql = "UPDATE m_karyawan SET nik='$nik', nama_karyawan='$nama', divisi='$divisi' WHERE id_karyawan='$id'";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error SQL: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="card p-4 shadow-sm">
    <h4 class="mb-4">Edit Data Karyawan</h4>
    <form method="POST">
        <div class="mb-3">
            <label>NIK</label>
            <input type="text" name="nik" value="<?php echo $d['nik']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" value="<?php echo $d['nama_karyawan']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Divisi</label>
            <input type="text" name="divisi" value="<?php echo $d['divisi']; ?>" class="form-control" required>
        </div>
        <button type="submit" name="update" class="btn btn-warning">Update Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>