<?php
include 'koneksi.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($koneksi, "DELETE FROM pengguna WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("location:index.php");
?>
