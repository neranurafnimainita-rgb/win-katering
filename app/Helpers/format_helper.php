<?php

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl_indo')) {
    function tgl_indo(?string $tanggal): string
    {
        if (empty($tanggal) || $tanggal === '0000-00-00') {
            return '-';
        }
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $t = strtotime($tanggal);

        return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
    }
}

if (! function_exists('badge')) {
    /** Label berwarna untuk status. */
    function badge(string $teks, string $jenis = 'abu'): string
    {
        return '<span class="badge badge-' . esc($jenis) . '">' . esc($teks) . '</span>';
    }
}

if (! function_exists('badge_pesanan')) {
    function badge_pesanan(string $status): string
    {
        $map = ['diproses' => 'kuning', 'diantar' => 'biru', 'selesai' => 'hijau'];

        return badge(ucfirst($status), $map[$status] ?? 'abu');
    }
}

if (! function_exists('badge_bayar')) {
    /** Status pembayaran dihitung dari total dan jumlah yang sudah terbayar. */
    function badge_bayar($total, $terbayar): string
    {
        if ((float) $terbayar <= 0) {
            return badge('Belum bayar', 'merah');
        }

        return (float) $terbayar >= (float) $total ? badge('Lunas', 'hijau') : badge('DP', 'kuning');
    }
}
