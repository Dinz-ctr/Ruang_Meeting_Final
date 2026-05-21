<?php 
include '../../config/database.php'; 
include '../../includes/header.php';

if(isset($_POST['simpan'])){
    $ruang = $_POST['id_ruang'];
    $tgl = $_POST['tanggal_rapat'];
    $m = $_POST['jam_mulai'];
    $s = $_POST['jam_selesai'];

    // Cek apakah ada jadwal lain di ruangan dan tanggal yang sama yang waktunya bentrok
    $cek = mysqli_query($conn, "SELECT * FROM t_booking WHERE id_ruang='$ruang' AND tanggal_rapat='$tgl' 
           AND NOT (jam_selesai <= '$m' OR jam_mulai >= '$s')");

    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Gagal! Ruangan sudah dipakai di jam tersebut.'); window.history.back();</script>";
    } else {
        mysqli_query($conn, "INSERT INTO t_booking (id_karyawan, id_ruang, tanggal_rapat, jam_mulai, jam_selesai, agenda) 
                             VALUES ('$_POST[id_karyawan]', '$ruang', '$tgl', '$m', '$s', '$_POST[agenda]')");
        echo "<script>alert('Booking berhasil!'); window.location='index.php';</script>";
    }
}
?>

<div class="card shadow-sm p-4 col-md-8 mx-auto">
    <h4 class="mb-4">Tambah Peminjaman Baru</h4>
    <form method="POST">
        <div class="mb-3">
            <label>Peminjam</label>
            <select name="id_karyawan" class="form-control" required>
                <?php 
                $k = mysqli_query($conn, "SELECT * FROM m_karyawan");
                while($d = mysqli_fetch_array($k)) echo "<option value='$d[id_karyawan]'>$d[nama_karyawan]</option>";
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Ruangan</label>
            <select name="id_ruang" class="form-control" required>
                <?php 
                $r = mysqli_query($conn, "SELECT * FROM m_ruangan");
                while($d = mysqli_fetch_array($r)) echo "<option value='$d[id_ruangan]'>$d[nama_ruangan]</option>";
                ?>
            </select>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3"><label>Tanggal</label><input type="date" name="tanggal_rapat" class="form-control" required></div>
            <div class="col-md-4 mb-3"><label>Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
            <div class="col-md-4 mb-3"><label>Selesai</label><input type="time" name="jam_selesai" class="form-control" required></div>
        </div>
        <div class="mb-3">
            <label>Agenda</label>
            <input type="text" name="agenda" class="form-control" placeholder="Tujuan rapat" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan Booking</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>