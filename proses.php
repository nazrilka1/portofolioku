<?php
$conn = mysqli_connect("localhost", "root", "", "db_portofolio");

$nama   = $_POST['nama'];
$email  = $_POST['email'];
$no_hp  = $_POST['no_hp'];
$alamat = $_POST['alamat'];
$pesan  = $_POST['pesan'];

$query = "INSERT INTO kontak (nama, email, no_hp, alamat, pesan)
          VALUES ('$nama', '$email', '$no_hp', '$alamat', '$pesan')";

if(mysqli_query($conn, $query)){
    echo "Pesan berhasil dikirim!";
} else {
    echo "Gagal menyimpan data";
}
?>