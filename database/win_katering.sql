-- Win Katering - struktur & data awal (MySQL / MariaDB)
-- Cara pakai: buat database `win_katering` di phpMyAdmin, lalu Import file ini.
-- (Alternatif: jalankan `php spark migrate` lalu `php spark db:seed WinKateringSeeder`)
-- Akun contoh:  karyawan / karyawan123   |   pemilik / pemilik123

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS laporan, pembayaran, detail_pesanan, pesanan, menu, pelanggan, pengguna;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pengguna (
  id_pengguna INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_pengguna VARCHAR(50) NOT NULL,
  username VARCHAR(30) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('karyawan','pemilik') NOT NULL,
  PRIMARY KEY (id_pengguna),
  UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pelanggan (
  id_pelanggan INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_pelanggan VARCHAR(50) NOT NULL,
  no_telepon VARCHAR(15) NOT NULL,
  alamat TEXT NOT NULL,
  PRIMARY KEY (id_pelanggan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE menu (
  id_menu INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_menu VARCHAR(50) NOT NULL,
  kategori VARCHAR(255) NOT NULL,
  harga DECIMAL(10,2) NOT NULL,
  status_menu ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (id_menu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pesanan (
  id_pesanan INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pelanggan INT(11) UNSIGNED NOT NULL,
  id_pengguna INT(11) UNSIGNED NOT NULL,
  tanggal_pesan DATE NOT NULL,
  tanggal_pengantaran DATE NOT NULL,
  total_harga DECIMAL(12,2) NOT NULL DEFAULT 0,
  status_pesanan ENUM('diproses','diantar','selesai') NOT NULL DEFAULT 'diproses',
  PRIMARY KEY (id_pesanan),
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pesanan_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE detail_pesanan (
  id_detail INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pesanan INT(11) UNSIGNED NOT NULL,
  id_menu INT(11) UNSIGNED NOT NULL,
  jumlah INT(11) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id_detail),
  CONSTRAINT fk_detail_pesanan FOREIGN KEY (id_pesanan) REFERENCES pesanan (id_pesanan) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detail_menu FOREIGN KEY (id_menu) REFERENCES menu (id_menu) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pembayaran (
  id_pembayaran INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pesanan INT(11) UNSIGNED NOT NULL,
  id_pengguna INT(11) UNSIGNED NOT NULL,
  tanggal_bayar DATE NOT NULL,
  jenis_pembayaran ENUM('DP','pelunasan') NOT NULL,
  metode_bayar ENUM('tunai','transfer','qris') NOT NULL,
  total_tagihan DECIMAL(12,2) NOT NULL,
  jumlah_bayar DECIMAL(12,2) NOT NULL,
  sisa_bayar DECIMAL(12,2) NOT NULL DEFAULT 0,
  kembalian DECIMAL(12,2) NOT NULL DEFAULT 0,
  status_pembayaran ENUM('DP','lunas') NOT NULL,
  PRIMARY KEY (id_pembayaran),
  CONSTRAINT fk_bayar_pesanan FOREIGN KEY (id_pesanan) REFERENCES pesanan (id_pesanan) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_bayar_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO pengguna (id_pengguna, nama_pengguna, username, password, role) VALUES
(1, 'Win (Karyawan)', 'karyawan', '$2y$10$IbW2C53EndYw6IUSB/tO/uejmVU6XDcDAyREHfqDYmTPtjPK0ssXm', 'karyawan'),
(2, 'Ibu Win (Pemilik)', 'pemilik', '$2y$10$zAOKsQ.S4d/MjyisKkFs3u6yQCEtKqE5JwklFpWdXg0EnNUb56hLC', 'pemilik');

INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_telepon, alamat) VALUES
(1, 'Siti Aminah', '081234567801', 'Jl. Melati No. 12, Tegal'),
(2, 'Budi Santoso', '081234567802', 'Jl. Merpati No. 5, Slawi'),
(3, 'Ratna Dewi', '081234567803', 'Perum Griya Asri B-7, Tegal'),
(4, 'Ahmad Fauzi', '081234567804', 'Jl. Pemuda No. 30, Tegal');

INSERT INTO menu (id_menu, nama_menu, kategori, harga, status_menu) VALUES
(1, 'Nasi Megono Komplit', 'nasi putih, megono, daging rendang, acar timun, lembarang tempe, telur kluwek, gereh', 32000, 'tersedia'),
(2, 'Nasi Megono Telur Kluwek', 'nasi putih, megono, telur kluwek, acar timun, daging rendang, petis tempe', 30000, 'tersedia'),
(3, 'Nasi Megono Acar Nanas', 'nasi putih, megono, acar nanas, daging rendang, telur asin', 30000, 'tersedia'),
(4, 'Nasi Megono Lembarang Tempe', 'nasi putih, megono, lembarang tempe, acar timun, daging rendang, telur asin', 30000, 'tersedia'),
(5, 'Nasi Megono Daging Semur', 'nasi putih, megono, acar timun, daging semur, sambal goreng telur, sambal goreng kentang', 30000, 'tersedia'),
(6, 'Nasi Megono Daging Sakang', 'nasi putih, megono, acar timun, daging sakang, sambal goreng kentang, telur asin', 30000, 'tersedia'),
(7, 'Nasi Megono Gurih Komplit', 'nasi putih, megono gurih, acar timun, daging sakang, sambal goreng telur, gereh', 32000, 'tersedia'),
(8, 'Nasi Megono Gurih', 'nasi putih, megono gurih, acar timun, daging sakang, sambal goreng telur', 30000, 'tersedia'),
(9, 'Nasi Gudeg Telur Asin', 'nasi putih, gudeg, kentang, acar nanas, daging rendang, telur asin', 30000, 'tersedia'),
(10, 'Nasi Gudeg Krecek', 'nasi putih, gudeg, daging rendang, krecek, telur kecap', 30000, 'tersedia'),
(11, 'Nasi Gudeg Opor Ayam', 'nasi putih, gudeg, opor ayam, rambak, telur kecap', 31000, 'tersedia'),
(12, 'Nasi Kebuli Sambal Goreng', 'nasi kebuli, acar nanas, daging semur, sambal goreng telur, kentang, kerupuk', 35000, 'tersedia'),
(13, 'Nasi Kebuli Telur Asin', 'nasi kebuli, daging semur, acar nanas, telur asin, kerupuk', 35000, 'tersedia'),
(14, 'Nasi Tomat', 'nasi tomat, acar nanas, sambal goreng kentang, sambal goreng telur, daging semur, kerupuk', 35000, 'tersedia'),
(15, 'Nasi Kuning Komplit', 'nasi kuning, petis tempe, abon, telur, ayam, kacang, perkedel, timun', 20000, 'tersedia'),
(16, 'Nasi Gurih', 'nasi gurih, daging semur, sambal goreng telur, kering tempe, acar nanas, sambal goreng kentang', 35000, 'tersedia'),
(17, 'Nasi Bento', 'nasi gurih, acar nanas, sambal goreng telur, kentang, petis, daging semur', 30000, 'tersedia'),
(18, 'Nasi Ayam Panggang', 'nasi putih, ayam panggang, megono, telur asin, lalapan, kerupuk', 35000, 'tersedia'),
(19, 'Nasi Ayam Panggang Merah', 'nasi putih, ayam panggang merah, megono, lalap, kerupuk', 35000, 'tersedia');

INSERT INTO pesanan (id_pesanan, id_pelanggan, id_pengguna, tanggal_pesan, tanggal_pengantaran, total_harga, status_pesanan) VALUES
(1, 1, 1, '2026-11-26', '2026-11-29', 3150000, 'selesai'),
(2, 2, 1, '2026-11-30', '2026-12-03', 1450000, 'selesai'),
(3, 3, 1, '2026-12-05', '2026-12-09', 1200000, 'diproses'),
(4, 4, 1, '2026-12-07', '2026-12-11', 3350000, 'diproses'),
(5, 1, 1, '2026-12-08', '2026-12-10', 700000, 'diproses');

INSERT INTO detail_pesanan (id_detail, id_pesanan, id_menu, jumlah, subtotal) VALUES
(1, 1, 1, 50, 1600000),
(2, 1, 11, 50, 1550000),
(3, 2, 14, 30, 1050000),
(4, 2, 15, 20, 400000),
(5, 3, 9, 40, 1200000),
(6, 4, 2, 100, 3000000),
(7, 4, 16, 10, 350000),
(8, 5, 18, 20, 700000);

INSERT INTO pembayaran (id_pembayaran, id_pesanan, id_pengguna, tanggal_bayar, jenis_pembayaran, metode_bayar, total_tagihan, jumlah_bayar, sisa_bayar, kembalian, status_pembayaran) VALUES
(1, 1, 1, '2026-11-26', 'DP', 'transfer', 3150000, 1500000, 1650000, 0, 'DP'),
(2, 1, 1, '2026-11-26', 'pelunasan', 'tunai', 1650000, 2000000, 0, 350000, 'lunas'),
(3, 2, 1, '2026-11-30', 'DP', 'tunai', 1450000, 500000, 950000, 0, 'DP'),
(4, 2, 1, '2026-11-30', 'pelunasan', 'tunai', 950000, 950000, 0, 0, 'lunas'),
(5, 3, 1, '2026-12-05', 'DP', 'qris', 1200000, 600000, 600000, 0, 'DP'),
(6, 5, 1, '2026-12-08', 'DP', 'transfer', 700000, 300000, 400000, 0, 'DP');

