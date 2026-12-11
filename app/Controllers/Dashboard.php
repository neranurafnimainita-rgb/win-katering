<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db   = db_connect();
        $data = ['judul' => 'Dashboard'];

        if (session('role') === 'pemilik') {
            $awal  = date('Y-m-01');
            $akhir = date('Y-m-t');
            $data['pesananBulanIni'] = $db->table('pesanan')->where('tanggal_pesan >=', $awal)->where('tanggal_pesan <=', $akhir)->countAllResults();
            $row = $db->table('pembayaran')->select('COALESCE(SUM(jumlah_bayar - kembalian), 0) AS total', false)
                ->where('tanggal_bayar >=', $awal)->where('tanggal_bayar <=', $akhir)->get()->getRowArray();
            $data['pendapatanBulanIni'] = (float) $row['total'];
            $data['belumLunas'] = (int) $db->query(
                'SELECT COUNT(*) AS n FROM pesanan p WHERE p.total_harga > (SELECT COALESCE(SUM(jumlah_bayar - kembalian), 0) FROM pembayaran b WHERE b.id_pesanan = p.id_pesanan)'
            )->getRow()->n;

            return view('dashboard/pemilik', $data);
        }

        foreach (['diproses', 'diantar', 'selesai'] as $s) {
            $data['jumlah'][$s] = $db->table('pesanan')->where('status_pesanan', $s)->countAllResults();
        }
        $data['menuTersedia'] = $db->table('menu')->where('status_menu', 'tersedia')->countAllResults();
        $data['menuHabis']    = $db->table('menu')->where('status_menu', 'habis')->countAllResults();
        $data['antar'] = (new \App\Models\PesananModel())
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.alamat')
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.id_pelanggan')
            ->where('status_pesanan !=', 'selesai')->orderBy('tanggal_pengantaran')->findAll(6);

        return view('dashboard/karyawan', $data);
    }
}
