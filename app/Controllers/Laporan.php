<?php

namespace App\Controllers;

use App\Libraries\DataLaporan;

/**
 * Use case: Lihat Laporan (karyawan) dan Cetak Laporan (pemilik).
 * Jenis laporan: Laporan Penjualan atau Laporan Keuangan. Laporan disusun dari data, tidak disimpan.
 */
class Laporan extends BaseController
{
    public function index()
    {
        $judul = session('role') === 'pemilik' ? 'Cetak Laporan' : 'Lihat Laporan';
        $get   = $this->request->getGet(['jenis_laporan', 'periode_awal', 'periode_akhir']);
        $data  = ['judul' => $judul, 'l' => null, 'data' => null];

        if (! $this->request->getGet('jenis_laporan')) {
            return view('laporan/index', $data);   // belum memilih: tampilkan form saja
        }

        $this->validator = service('validation');
        $this->validator->setRules([
            'jenis_laporan' => ['label' => 'Jenis laporan', 'rules' => 'required|in_list[penjualan,keuangan]'],
            'periode_awal'  => ['label' => 'Periode awal', 'rules' => 'required|valid_date[Y-m-d]'],
            'periode_akhir' => ['label' => 'Periode akhir', 'rules' => 'required|valid_date[Y-m-d]'],
        ]);
        $errors = $this->validator->run($get) ? [] : $this->validator->getErrors();
        if (! $errors && $get['periode_akhir'] < $get['periode_awal']) {
            $errors['periode_akhir'] = 'Periode akhir tidak boleh lebih awal dari periode awal.';
        }
        if ($errors) {
            return view('laporan/index', $data + ['errors' => $errors, 'f' => $get]);
        }

        $data['l']    = $get;
        $data['data'] = (new DataLaporan())->susun($get['jenis_laporan'], $get['periode_awal'], $get['periode_akhir']);

        return view('laporan/index', $data);
    }
}
