<?php
$host = "localhost";
$user = "root"; // ubah jika pakai user lain
$pass = "";
$db   = "perpustakaan";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
?>
