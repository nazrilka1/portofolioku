<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","db_portofolio");
$data = mysqli_query($conn,"SELECT * FROM kontak ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="admin-header">
<h1>Kolaborasi dan Kerja Sama</h1>
<p>Pesan Masuk</p>
</div>

<div class="container section">

<table class="table-modern">
<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>No HP</th>
<th>Alamat</th>
<th>Pesan</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['nama'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['no_hp'] ?></td>
<td><?= $row['alamat'] ?></td>
<td><?= $row['pesan'] ?></td>
</tr>
<?php } ?>

</table>

<a href="login.php" class="logout">Keluar</a>

</div>

</body>
</html>