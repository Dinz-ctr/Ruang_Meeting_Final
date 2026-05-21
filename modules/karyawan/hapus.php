<?php 
include '../../config/database.php'; 
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM m_karyawan WHERE id_karyawan='$id'");
header("Location: index.php");
?>