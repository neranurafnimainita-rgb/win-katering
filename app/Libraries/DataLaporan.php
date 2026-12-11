<?php

namespace App\Libraries;

/** Menyusun isi Laporan Penjualan / Laporan Keuangan langsung dari data pesanan dan pembayaran (tidak disimpan). */
class DataLaporan
{
    /** Menyusun isi laporan dari data pesanan / pembayaran pada periode yang dipilih. */
    public function susun(string $jenis, string $awal, string $akhir): array
    {
        $db = db_connect();
        if ($jenis === 'penjualan') {
            $baris = $db->table('pesanan')
                ->select('pesanan.*, pelanggan.nama_pelanggan')
                ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.id_pelanggan')
                ->where('tanggal_pesan >=', $awal)->where('tanggal_pesan <=', $akhir)
                ->orderBy('tanggal_pesan')->orderBy('id_pesanan')->get()->getResultArray();
            $rekap = $db->table('detail_pesanan')
                ->select('menu.nama_menu, SUM(detail_pesanan.jumlah) AS jumlah, SUM(detail_pesanan.subtotal) AS subtotal')
                ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
                ->join('pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan')
                ->where('tanggal_pesan >=', $awal)->where('tanggal_pesan <=', $akhir)
                ->groupBy('menu.id_menu, menu.nama_menu')->orderBy('jumlah', 'DESC')->get()->getResultArray();
            $total = array_sum(array_column($baris, 'total_harga'));

            return ['baris' => $baris, 'rekap' => $rekap, 'total' => $total, 'jumlah' => count($baris)];
        }

        $baris = $db->table('pembayaran')
            ->select('pembayaran.*, pelanggan.nama_pelanggan')
            ->join('pesanan', 'pesanan.id_pesanan = pembayaran.id_pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.id_pelanggan')
            ->where('tanggal_bayar >=', $awal)->where('tanggal_bayar <=', $akhir)
            ->orderBy('tanggal_bayar')->orderBy('id_pembayaran')->get()->getResultArray();
        $total = 0;
        foreach ($baris as $b) {
            $total += $b['jumlah_bayar'] - $b['kembalian'];
        }

        return ['baris' => $baris, 'rekap' => [], 'total' => $total, 'jumlah' => count($baris)];
    }
}
