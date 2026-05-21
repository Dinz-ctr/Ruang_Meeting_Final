<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("host.docker.internal", "root", "", "db_office_smart");
// Gunakan host.docker.internal untuk akses database Laragon dari Docker
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }
?>