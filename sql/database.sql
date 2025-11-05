CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE penulis (
  id_penulis INT AUTO_INCREMENT PRIMARY KEY,
  nama_penulis VARCHAR(100) NOT NULL,
  negara VARCHAR(50)
);

CREATE TABLE buku (
  id_buku INT AUTO_INCREMENT PRIMARY KEY,
  judul_buku VARCHAR(150) NOT NULL,
  tahun_terbit YEAR,
  id_penulis INT,
  FOREIGN KEY (id_penulis) REFERENCES penulis(id_penulis)
);

-- Data contoh
INSERT INTO penulis (nama_penulis, negara) VALUES
('Andrea Hirata', 'Indonesia'),
('J.K. Rowling', 'Inggris'),
('Tere Liye', 'Indonesia');

INSERT INTO buku (judul_buku, tahun_terbit, id_penulis) VALUES
('Laskar Pelangi', 2005, 1),
('Harry Potter and the Sorcerer\'s Stone', 1997, 2),
('Rindu', 2014, 3);
