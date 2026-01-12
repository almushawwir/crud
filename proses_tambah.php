<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];

$stmt = mysqli_prepare($koneksi, "INSERT INTO pengguna (nama, email) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $nama, $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("location:index.php");
?>
