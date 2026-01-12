<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];

$stmt = mysqli_prepare($koneksi, "UPDATE pengguna SET nama = ?, email = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ssi", $nama, $email, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("location:index.php");
?>
