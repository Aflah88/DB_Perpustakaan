<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Buku</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Tambah Buku Baru</h1>

  <form method="POST">
    <label>Judul Buku:</label><br>
    <input type="text" name="judul_buku" required><br>

    <label>Tahun Terbit:</label><br>
    <input type="number" name="tahun_terbit" min="1900" max="2099" required><br>

    <label>Penulis:</label><br>
    <select name="id_penulis" required>
      <option value="">-- Pilih Penulis --</option>
      <?php
        $penulis = $conn->query("SELECT * FROM penulis ORDER BY nama_penulis");
        while ($row = $penulis->fetch_assoc()) {
          echo "<option value='{$row['id_penulis']}'>{$row['nama_penulis']}</option>";
        }
      ?>
    </select><br>

    <button type="submit" name="submit">Simpan</button>
  </form>

  <a href="index.php" class="btn">← Kembali</a>

  <?php
  if (isset($_POST['submit'])) {
    $judul = $_POST['judul_buku'];
    $tahun = $_POST['tahun_terbit'];
    $penulis = $_POST['id_penulis'];

    $sql = "INSERT INTO buku (judul_buku, tahun_terbit, id_penulis) VALUES ('$judul', '$tahun', '$penulis')";
    if ($conn->query($sql)) {
      echo "<p style='color:green;'>Data berhasil disimpan!</p>";
    } else {
      echo "<p style='color:red;'>Gagal: " . $conn->error . "</p>";
    }
  }
  ?>
</body>
</html>
