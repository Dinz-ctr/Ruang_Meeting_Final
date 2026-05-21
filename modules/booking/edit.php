<?php 
include '../../config/database.php'; include '../../includes/header.php';
$d = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM t_booking WHERE id_booking='$_GET[id]'"));
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE t_booking SET id_ruang='$_POST[id_ruang]', tanggal_rapat='$_POST[tgl]', agenda='$_POST[agenda]' WHERE id_booking='$_GET[id]'");
    echo "<script>alert('Update Berhasil!'); window.location='index.php';</script>";
}
?>
<div class="container"><div class="card p-4">
    <h4>Edit Booking</h4>
    <form method="POST">
        <div class="mb-3"><label>Ruangan</label>
            <select name="id_ruang" class="form-control"><?php $r = mysqli_query($conn, "SELECT * FROM m_ruangan");
            while($row = mysqli_fetch_array($r)) { $sel = ($row['id_ruangan'] == $d['id_ruang']) ? 'selected' : ''; echo "<option value='$row[id_ruangan]' $sel>$row[nama_ruangan]</option>"; } ?>
            </select>
        </div>
        <div class="mb-3"><label>Tanggal</label><input type="date" name="tgl" value="<?=$d['tanggal_rapat']?>" class="form-control"></div>
        <div class="mb-3"><label>Agenda</label><input type="text" name="agenda" value="<?=$d['agenda']?>" class="form-control"></div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
    </form>
</div></div>
<?php include '../../includes/footer.php'; ?>