#  Win Katering — Sistem Informasi Penjualan (CodeIgniter 4)

Aplikasi web untuk tugas PBW2 (framework **CodeIgniter 4.5.8**, tanpa PHP native murni).
Fitur mengikuti dokumen SRS: use case, activity, class entitas (6 tabel), dan sequence diagram.

## Kebutuhan
- PHP **8.1+** dengan ekstensi `intl`, `mbstring`, `mysqlnd` (XAMPP terbaru sudah lengkap; cek `extension=intl` di php.ini)
- MySQL / MariaDB (XAMPP)
- Tidak perlu Composer — folder `system/` CodeIgniter sudah ada di dalam project.

## Cara menjalankan
1. Buat database kosong bernama **win_katering** di phpMyAdmin.
2. Import `database/win_katering.sql` (struktur tabel + data contoh).
   *(alternatif: `php spark migrate` lalu `php spark db:seed WinKateringSeeder`)*
3. Cek `.env` — sesuaikan `database.default.username/password` bila MySQL Anda memakai password.
4. Buka terminal di folder project, jalankan:
   ```
   php spark serve
   ```
5. Buka **http://localhost:8080/**

Jika memakai XAMPP tanpa `spark serve`: letakkan folder ini di `htdocs/win_katering`, ubah `app.baseURL` di `.env`
menjadi `http://localhost/win_katering/public/`, lalu buka alamat tersebut.

## Akun contoh
| Peran    | Username   | Password      |
|----------|------------|---------------|
| Karyawan | karyawan   | karyawan123   |
| Pemilik  | pemilik    | pemilik123    |

Login dilakukan di satu halaman: isi username, password, dan pilih peran.

## Peta fitur ke use case SRS
| Use case | Peran | Halaman / menu |
|---|---|---|
| Login | Karyawan, Pemilik | `/login` |
| Menerima Pesanan | Karyawan | Tambah Pesanan Baru (cek ketersediaan menu, tanggal pengantaran) |
| Mengelola Data Pesanan | Karyawan | Data Pesanan (cari, ubah, hapus, ubah status diproses/diantar/selesai) |
| Mencatat Pembayaran | Karyawan | Mencatat Pembayaran → Bayar (DP / pelunasan, sisa, kembalian); juga lewat Detail Pesanan |
| Nota (extend dari Mencatat Pembayaran) | Karyawan | Muncul setelah pembayaran dicatat; juga lewat tombol Nota di Riwayat Pembayaran → Cetak Nota |
| Mengelola Data Menu | Karyawan | Data Menu (tambah, ubah, hapus, cari) |
| Lihat Laporan | Karyawan | Lihat Laporan (pilih Laporan Penjualan / Laporan Keuangan dan periode) |
| Cetak Laporan | Pemilik | Cetak Laporan (Laporan Penjualan / Laporan Keuangan, lalu tombol Cetak Laporan) |

Laporan disusun langsung dari data pesanan dan pembayaran, tidak disimpan di tabel tersendiri.

## Syarat teknis tugas
- **Autentikasi**: login dengan password ter-hash (`password_hash`), session, logout.
- **Hak akses (role)**: filter `auth` dan `role` (`app/Filters`) — karyawan dan pemilik punya menu berbeda.
- **Validasi form**: validasi sisi server di semua form (CodeIgniter Validation) + proteksi CSRF.
- **CRUD**: Menu (C/R/U/D) dan Pesanan (C/R/U/D) beserta detailnya.

## Struktur penting
```
app/Config/Routes.php          rute + filter hak akses
app/Controllers/               Auth, Dashboard, MenuKatering, Pesanan, Pembayaran, Laporan
app/Models/                    satu model per tabel (sesuai class entitas)
app/Database/Migrations/       pembuatan 6 tabel
app/Database/Seeds/            akun & data contoh
app/Views/                     tampilan (layout, auth, menu, pesanan, pembayaran, laporan)
public/css, public/js          gaya & skrip
database/win_katering.sql      dump MySQL siap import
```
