<?php 
include 'config/database.php'; 
include 'includes/header.php'; // Sesuaikan path jika perlu
?>
<h3>Log Aktivitas Penghapusan</h3>
<table class="table">
    <tr><th>ID</th><th>Keterangan</th><th>Waktu</th></tr>
    <?php 
    $q = mysqli_query($conn, "SELECT * FROM t_log_aktivitas ORDER BY waktu DESC");
    while($l = mysqli_fetch_array($q)){
        echo "<tr><td>$l[id_log]</td><td>$l[keterangan]</td><td>$l[waktu]</td></tr>";
    }
    ?>
</table>