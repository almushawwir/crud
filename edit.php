<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengguna</title>
</head>
<body>

<h2>Edit Data Pengguna</h2>

<a href="index.php">Kembali</a>
<br/><br/>

<?php
include 'koneksi.php';
$id = $_GET['id'];
$stmt = mysqli_prepare($koneksi, "SELECT * FROM pengguna WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while ($d = mysqli_fetch_array($result)) {
    ?>
    <form action="proses_edit.php" method="post">
    <label for="nama">Nama</label><br/>
        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($d['nama']); ?>"><br/>
    <label for="email">Email</label><br/>
    <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($d['email']); ?>"><br/><br/>
        <input type="submit" value="Simpan">
    </form>
    <?php
}
?>

</body>
</html>
