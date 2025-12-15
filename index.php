<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Pendapatan Aset Wisata</title>
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/script.js"></script>
</head>
<body>

<h1>Data Pendapatan Aset</h1>
<h3>Taman Wisata Alam Lestari</h3>

<a href="tambah.php" class="btn">+ Tambah Aset</a>
<a href="profil.php" class="btn">Profil Wisata</a>

<table>
<tr>
  <th>No</th>
  <th>Nama Aset</th>
  <th>Kategori</th>
  <th>Pendapatan</th>
  <th>Aksi</th>
</tr>

<?php
$no=1;
$data=mysqli_query($conn,"SELECT * FROM aset");
while($d=mysqli_fetch_array($data)){
?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $d['nama_aset'] ?></td>
  <td><?= $d['kategori'] ?></td>
  <td>Rp <?= number_format($d['pendapatan']) ?></td>
  <td>
    <a href="edit.php?id=<?= $d['id'] ?>">Edit</a> |
    <a href="?hapus=<?= $d['id'] ?>" onclick="return confirmHapus()">Hapus</a>
  </td>
</tr>
<?php } ?>
</table>

<?php
if(isset($_GET['hapus'])){
  mysqli_query($conn,"DELETE FROM aset WHERE id='$_GET[hapus]'");
  echo "<script>alert('Data berhasil dihapus');location='index.php';</script>";
}
?>

</body>
</html>
