<?php

namespace App\Controllers;

use App\Models\DetailPesananModel;
use App\Models\PembayaranModel;
use App\Models\PesananModel;

/** Use case: Mencatat Pembayaran (DP dan pelunasan saat pesanan diantar); Nota adalah extend-nya. */
class Pembayaran extends BaseController
{
    /** Daftar pesanan beserta sisa tagihan; dari sini karyawan memilih pesanan yang akan dibayar. */
    public function index()
    {
        $cari = trim((string) $this->request->getGet('cari'));

        return view('pembayaran/index', [
            'judul' => 'Mencatat Pembayaran', 'cari' => $cari, 'daftar' => (new PesananModel())->daftar($cari ?: null),
        ]);
    }

    public function bayar(int $idPesanan)
    {
        $p = (new PesananModel())->lengkap($idPesanan);
        if (! $p) {
            return redirect()->to('/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }
        $tagihan = max(0, (float) $p['total_harga'] - (float) $p['terbayar']);
        if ($tagihan <= 0) {
            return redirect()->to('/pesanan/detail/' . $idPesanan)->with('success', 'Pesanan ini sudah lunas.');
        }

        return view('pembayaran/form', [
            'judul' => 'Pembayaran Pesanan #' . $idPesanan, 'p' => $p, 'tagihan' => $tagihan,
            'items' => (new DetailPesananModel())->byPesanan($idPesanan),
        ]);
    }

    public function simpan(int $idPesanan)
    {
        $p = (new PesananModel())->lengkap($idPesanan);
        if (! $p) {
            return redirect()->to('/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }
        $tagihan = max(0, (float) $p['total_harga'] - (float) $p['terbayar']);
        if ($tagihan <= 0) {
            return redirect()->to('/pesanan/detail/' . $idPesanan)->with('error', 'Pesanan ini sudah lunas.');
        }

        $aturan = [
            'jenis_pembayaran' => ['label' => 'Jenis pembayaran', 'rules' => 'required|in_list[DP,pelunasan]'],
            'metode_bayar'     => ['label' => 'Metode bayar', 'rules' => 'required|in_list[tunai,transfer,qris]'],
            'jumlah_bayar'     => ['label' => 'Jumlah bayar', 'rules' => 'required|numeric|greater_than[0]|less_than[1000000000]'],
        ];
        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $jenis  = $this->request->getPost('jenis_pembayaran');
        $jumlah = (float) $this->request->getPost('jumlah_bayar');
        if ($jenis === 'DP' && $jumlah >= $tagihan) {
            return redirect()->back()->withInput()->with('errors', ['jumlah_bayar' => 'Jumlah DP harus kurang dari tagihan (' . rupiah($tagihan) . '). Pilih jenis "pelunasan" untuk membayar penuh.']);
        }
        if ($jenis === 'pelunasan' && $jumlah < $tagihan) {
            return redirect()->back()->withInput()->with('errors', ['jumlah_bayar' => 'Pelunasan harus minimal sebesar sisa tagihan (' . rupiah($tagihan) . ').']);
        }

        // Sistem menghitung sisa bayar, kembalian, dan status pembayaran.
        $sisa      = max(0, $tagihan - $jumlah);
        $kembalian = max(0, $jumlah - $tagihan);
        $model     = new PembayaranModel();
        $model->insert([
            'id_pesanan' => $idPesanan, 'id_pengguna' => session('id_pengguna'),
            'tanggal_bayar' => date('Y-m-d'), 'jenis_pembayaran' => $jenis,
            'metode_bayar' => $this->request->getPost('metode_bayar'),
            'total_tagihan' => $tagihan, 'jumlah_bayar' => $jumlah, 'sisa_bayar' => $sisa,
            'kembalian' => $kembalian, 'status_pembayaran' => $sisa <= 0 ? 'lunas' : 'DP',
        ]);

        return redirect()->to('/pembayaran/nota/' . $model->getInsertID())->with('success', 'Pembayaran berhasil dicatat.');
    }

    /** Nota pembayaran hanya muncul setelah pembayaran dilakukan. */
    public function nota(int $idPembayaran)
    {
        $byr = db_connect()->table('pembayaran')
            ->select('pembayaran.*, pengguna.nama_pengguna')
            ->join('pengguna', 'pengguna.id_pengguna = pembayaran.id_pengguna')
            ->where('id_pembayaran', $idPembayaran)->get()->getRowArray();
        if (! $byr) {
            return redirect()->to('/pesanan')->with('error', 'Nota tidak ditemukan.');
        }
        $p = (new PesananModel())->lengkap((int) $byr['id_pesanan']);

        return view('pembayaran/nota', [
            'judul' => 'Nota Pembayaran #' . $idPembayaran, 'byr' => $byr, 'p' => $p,
            'items' => (new DetailPesananModel())->byPesanan((int) $byr['id_pesanan']),
        ]);
    }
}
