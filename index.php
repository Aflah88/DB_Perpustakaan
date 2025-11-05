<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Buku dan Penulis</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>📚 Daftar Buku dan Penulis</h1>

  <a href="tambah_buku.php" class="btn">+ Tambah Buku</a>

  <table>
    <tr>
      <th>No</th>
      <th>Judul Buku</th>
      <th>Tahun</th>
      <th>Penulis</th>
      <th>Negara</th>
    </tr>
    <?php
      $sql = "SELECT b.judul_buku, b.tahun_terbit, p.nama_penulis, p.negara
              FROM buku b
              JOIN penulis p ON b.id_penulis = p.id_penulis
              ORDER BY b.id_buku DESC";
      $result = $conn->query($sql);
      $no = 1;
      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>".$no++."</td>
                  <td>".$row['judul_buku']."</td>
                  <td>".$row['tahun_terbit']."</td>
                  <td>".$row['nama_penulis']."</td>
                  <td>".$row['negara']."</td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='5'>Belum ada data buku.</td></tr>";
      }
    ?>
  </table>
</body>
</html>
