<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Aset Wisata</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h2>Tambah Aset Wisata</h2>

<form method="post">
  <input type="text" name="nama" placeholder="Nama Aset" required>
  <input type="text" name="kategori" placeholder="Kategori Aset" required>
  <input type="number" name="pendapatan" placeholder="Pendapatan (Rp)" required>
  <button name="simpan">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
  mysqli_query($conn,"INSERT INTO aset VALUES(
    '',
    '$_POST[nama]',
    '$_POST[kategori]',
    '$_POST[pendapatan]'
  )");
  echo "<script>alert('Data berhasil ditambahkan');location='index.php';</script>";
}
?>

</body>
</html>
