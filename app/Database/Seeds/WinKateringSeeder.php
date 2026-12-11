<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Data awal: akun login, daftar menu, dan beberapa contoh pesanan agar laporan tidak kosong. */
class WinKateringSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;

        $db->table('pengguna')->insertBatch([
            ['nama_pengguna' => 'Win (Karyawan)', 'username' => 'karyawan', 'password' => password_hash('karyawan123', PASSWORD_DEFAULT), 'role' => 'karyawan'],
            ['nama_pengguna' => 'Ibu Win (Pemilik)', 'username' => 'pemilik', 'password' => password_hash('pemilik123', PASSWORD_DEFAULT), 'role' => 'pemilik'],
        ]);

        $db->table('menu')->insertBatch([
            ['nama_menu' => 'Nasi Megono Komplit', 'kategori' => 'nasi putih, megono, daging rendang, acar timun, lembarang tempe, telur kluwek, gereh', 'harga' => 32000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Megono Telur Kluwek', 'kategori' => 'nasi putih, megono, telur kluwek, acar timun, daging rendang, petis tempe', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Megono Acar Nanas', 'kategori' => 'nasi putih, megono, acar nanas, daging rendang, telur asin', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Megono Lembarang Tempe', 'kategori' => 'nasi putih, megono, lembarang tempe, acar timun, daging rendang, telur asin', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Megono Daging Semur', 'kategori' => 'nasi putih, megono, acar timun, daging semur, sambal goreng telur, sambal goreng kentang', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Megono Daging Sakang', 'kategori' => 'nasi putih, megono, acar timun, daging sakang, sambal goreng kentang, telur asin', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Megono Gurih Komplit', 'kategori' => 'nasi putih, megono gurih, acar timun, daging sakang, sambal goreng telur, gereh', 'harga' => 32000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Megono Gurih', 'kategori' => 'nasi putih, megono gurih, acar timun, daging sakang, sambal goreng telur', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Gudeg Telur Asin', 'kategori' => 'nasi putih, gudeg, kentang, acar nanas, daging rendang, telur asin', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Gudeg Krecek', 'kategori' => 'nasi putih, gudeg, daging rendang, krecek, telur kecap', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Gudeg Opor Ayam', 'kategori' => 'nasi putih, gudeg, opor ayam, rambak, telur kecap', 'harga' => 31000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Kebuli Sambal Goreng', 'kategori' => 'nasi kebuli, acar nanas, daging semur, sambal goreng telur, kentang, kerupuk', 'harga' => 35000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Kebuli Telur Asin', 'kategori' => 'nasi kebuli, daging semur, acar nanas, telur asin, kerupuk', 'harga' => 35000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Tomat', 'kategori' => 'nasi tomat, acar nanas, sambal goreng kentang, sambal goreng telur, daging semur, kerupuk', 'harga' => 35000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Kuning Komplit', 'kategori' => 'nasi kuning, petis tempe, abon, telur, ayam, kacang, perkedel, timun', 'harga' => 20000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Gurih', 'kategori' => 'nasi gurih, daging semur, sambal goreng telur, kering tempe, acar nanas, sambal goreng kentang', 'harga' => 35000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Bento', 'kategori' => 'nasi gurih, acar nanas, sambal goreng telur, kentang, petis, daging semur', 'harga' => 30000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Ayam Panggang', 'kategori' => 'nasi putih, ayam panggang, megono, telur asin, lalapan, kerupuk', 'harga' => 35000, 'status_menu' => 'tersedia'],
            ['nama_menu' => 'Nasi Ayam Panggang Merah', 'kategori' => 'nasi putih, ayam panggang merah, megono, lalap, kerupuk', 'harga' => 35000, 'status_menu' => 'tersedia'],
        ]);

        $hariIni = date('Y-m-d');
        $hari    = static fn (int $n) => date('Y-m-d', strtotime(($n >= 0 ? '+' : '') . $n . ' days'));

        $pelanggan = [
            ['nama_pelanggan' => 'Siti Aminah', 'no_telepon' => '081234567801', 'alamat' => 'Jl. Melati No. 12, Tegal'],
            ['nama_pelanggan' => 'Budi Santoso', 'no_telepon' => '081234567802', 'alamat' => 'Jl. Merpati No. 5, Slawi'],
            ['nama_pelanggan' => 'Ratna Dewi', 'no_telepon' => '081234567803', 'alamat' => 'Perum Griya Asri B-7, Tegal'],
            ['nama_pelanggan' => 'Ahmad Fauzi', 'no_telepon' => '081234567804', 'alamat' => 'Jl. Pemuda No. 30, Tegal'],
        ];
        $db->table('pelanggan')->insertBatch($pelanggan);

        // [pelanggan, tgl pesan, tgl antar, status, [[menu, jumlah], ...], [[jenis, metode, jumlah_bayar], ...]]
        $contoh = [
            [1, $hari(-12), $hari(-9), 'selesai', [[1, 50], [11, 50]], [['DP', 'transfer', 1500000], ['pelunasan', 'tunai', 2000000]]],
            [2, $hari(-8), $hari(-5), 'selesai', [[14, 30], [15, 20]], [['DP', 'tunai', 500000], ['pelunasan', 'tunai', 950000]]],
            [3, $hari(-3), $hari(1), 'diproses', [[9, 40]], [['DP', 'qris', 600000]]],
            [4, $hari(-1), $hari(3), 'diproses', [[2, 100], [16, 10]], []],
            [1, $hariIni, $hari(2), 'diproses', [[18, 20]], [['DP', 'transfer', 300000]]],
        ];
        $harga = array_column($db->table('menu')->get()->getResultArray(), 'harga', 'id_menu');

        foreach ($contoh as [$idPel, $tglPesan, $tglAntar, $status, $item, $bayar]) {
            $total = 0;
            foreach ($item as [$m, $j]) {
                $total += $harga[$m] * $j;
            }
            $db->table('pesanan')->insert([
                'id_pelanggan' => $idPel, 'id_pengguna' => 1, 'tanggal_pesan' => $tglPesan,
                'tanggal_pengantaran' => $tglAntar, 'total_harga' => $total, 'status_pesanan' => $status,
            ]);
            $idPesanan = $db->insertID();
            foreach ($item as [$m, $j]) {
                $db->table('detail_pesanan')->insert(['id_pesanan' => $idPesanan, 'id_menu' => $m, 'jumlah' => $j, 'subtotal' => $harga[$m] * $j]);
            }
            $terbayar = 0;
            foreach ($bayar as [$jenis, $metode, $jumlah]) {
                $tagihan = $total - $terbayar;
                $sisa    = max(0, $tagihan - $jumlah);
                $kembali = max(0, $jumlah - $tagihan);
                $db->table('pembayaran')->insert([
                    'id_pesanan' => $idPesanan, 'id_pengguna' => 1, 'tanggal_bayar' => $tglPesan,
                    'jenis_pembayaran' => $jenis, 'metode_bayar' => $metode, 'total_tagihan' => $tagihan,
                    'jumlah_bayar' => $jumlah, 'sisa_bayar' => $sisa, 'kembalian' => $kembali,
                    'status_pembayaran' => $sisa == 0 ? 'lunas' : 'DP',
                ]);
                $terbayar += $jumlah - $kembali;
            }
        }
    }
}
