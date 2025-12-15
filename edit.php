<?php
include 'koneksi.php';
$data=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM aset WHERE id='$_GET[id]'"));
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Aset Wisata</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h2>Edit Aset Wisata</h2>

<form method="post">
  <input type="text" name="nama" value="<?= $data['nama_aset'] ?>">
  <input type="text" name="kategori" value="<?= $data['kategori'] ?>">
  <input type="number" name="pendapatan" value="<?= $data['pendapatan'] ?>">
  <button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
  mysqli_query($conn,"UPDATE aset SET
    nama_aset='$_POST[nama]',
    kategori='$_POST[kategori]',
    pendapatan='$_POST[pendapatan]'
    WHERE id='$_GET[id]'
  ");
  echo "<script>alert('Data berhasil diupdate');location='index.php';</script>";
}
?>

</body>
</html>
