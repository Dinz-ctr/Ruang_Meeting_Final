<?php 
include '../../config/database.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM m_ruangan WHERE id_ruangan='$id'");
header("Location: index.php");
?>