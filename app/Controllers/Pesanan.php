<?php

namespace App\Controllers;

use App\Models\DetailPesananModel;
use App\Models\MenuModel;
use App\Models\PelangganModel;
use App\Models\PembayaranModel;
use App\Models\PesananModel;

/** Use case: Menerima Pesanan dan Mengelola Data Pesanan. */
class Pesanan extends BaseController
{
    private PesananModel $pesanan;

    public function __construct()
    {
        $this->pesanan = new PesananModel();
    }

    private function aturan(bool $baru): array
    {
        $a = [
            'nama_pelanggan'      => ['label' => 'Nama pelanggan', 'rules' => 'required|min_length[3]|max_length[50]'],
            'no_telepon'          => ['label' => 'No. telepon', 'rules' => 'required|regex_match[/^[0-9+]{8,15}$/]', 'errors' => ['regex_match' => 'No. telepon harus 8-15 digit angka.']],
            'alamat'              => ['label' => 'Alamat', 'rules' => 'required|min_length[5]'],
            'tanggal_pengantaran' => ['label' => 'Tanggal pengantaran', 'rules' => 'required|valid_date[Y-m-d]'],
        ];
        if (! $baru) {
            $a['status_pesanan'] = ['label' => 'Status pesanan', 'rules' => 'required|in_list[diproses,diantar,selesai]'];
        }

        return $a;
    }

    /**
     * Membaca baris menu + jumlah dari form, lalu memeriksa ketersediaan menu.
     * Mengembalikan [item, error[]].
     */
    private function bacaItem(): array
    {
        $ids = (array) $this->request->getPost('id_menu');
        $jml = (array) $this->request->getPost('jumlah');
        $item = [];
        $err  = [];
        $menuModel = new MenuModel();

        foreach ($ids as $i => $id) {
            $id = (int) $id;
            $j  = (int) ($jml[$i] ?? 0);
            if ($id === 0 && $j === 0) {
                continue;
            }
            $m = $id ? $menuModel->find($id) : null;
            if (! $m) {
                $err[] = 'Baris ' . ($i + 1) . ': pilih menu terlebih dahulu.';
                continue;
            }
            if ($j < 1 || $j > 5000) {
                $err[] = 'Jumlah untuk "' . $m['nama_menu'] . '" harus berupa angka 1 - 5000.';
                continue;
            }
            if ($m['status_menu'] !== 'tersedia') {
                $err[] = 'Menu "' . $m['nama_menu'] . '" sedang tidak tersedia. Beritahu pelanggan dan tanyakan apakah pesanan diganti.';
                continue;
            }
            if (isset($item[$id])) {
                $item[$id]['jumlah'] += $j;
            } else {
                $item[$id] = ['id_menu' => $id, 'jumlah' => $j, 'harga' => (float) $m['harga']];
            }
        }
        if (! $item && ! $err) {
            $err[] = 'Tambahkan minimal satu menu pada pesanan.';
        }

        return [array_values($item), $err];
    }

    private function formData(?array $pesanan, array $items): array
    {
        return [
            'pesanan' => $pesanan,
            'items'   => $items,
            'menu'    => (new MenuModel())->orderBy('kategori')->orderBy('nama_menu')->findAll(),
        ];
    }

    public function index()
    {
        $cari = trim((string) $this->request->getGet('cari'));

        return view('pesanan/index', ['judul' => 'Data Pesanan', 'daftar' => $this->pesanan->daftar($cari), 'cari' => $cari]);
    }

    public function tambah()
    {
        $old = old('id_menu');
        $items = [];
        foreach ((array) $old as $i => $id) {
            $items[] = ['id_menu' => $id, 'jumlah' => old('jumlah')[$i] ?? 1];
        }

        return view('pesanan/form', $this->formData(null, $items) + ['judul' => 'Terima Pesanan Baru', 'aksi' => 'pesanan/simpan']);
    }

    public function simpan()
    {
        $errors = [];
        if (! $this->validate($this->aturan(true))) {
            $errors = $this->validator->getErrors();
        }
        $tgl = (string) $this->request->getPost('tanggal_pengantaran');
        if (! isset($errors['tanggal_pengantaran']) && $tgl < date('Y-m-d')) {
            $errors['tanggal_pengantaran'] = 'Tanggal pengantaran tidak boleh sebelum hari ini.';
        }
        [$item, $errItem] = $this->bacaItem();
        $errors = array_merge($errors, $errItem);
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db = db_connect();
        $db->transStart();
        $idPelanggan = $this->simpanPelanggan();
        $total = 0;
        foreach ($item as $it) {
            $total += $it['harga'] * $it['jumlah'];
        }
        $this->pesanan->insert([
            'id_pelanggan' => $idPelanggan, 'id_pengguna' => session('id_pengguna'),
            'tanggal_pesan' => date('Y-m-d'), 'tanggal_pengantaran' => $tgl,
            'total_harga' => $total, 'status_pesanan' => 'diproses',
        ]);
        $idPesanan = $this->pesanan->getInsertID();
        $this->simpanDetail($idPesanan, $item);
        $db->transComplete();

        return redirect()->to('/pesanan/detail/' . $idPesanan)->with('success', 'Pesanan berhasil disimpan. Pembayaran (DP) dapat dicatat dari halaman ini.');
    }

    /** Pelanggan dengan nomor telepon yang sama dipakai ulang agar data tidak ganda. */
    private function simpanPelanggan(?int $idLama = null): int
    {
        $pel  = new PelangganModel();
        $data = $this->request->getPost(['nama_pelanggan', 'no_telepon', 'alamat']);
        if ($idLama) {
            $pel->update($idLama, $data);

            return $idLama;
        }
        $ada = $pel->where('no_telepon', $data['no_telepon'])->first();
        if ($ada) {
            $pel->update($ada['id_pelanggan'], $data);

            return (int) $ada['id_pelanggan'];
        }

        return (int) $pel->insert($data, true);
    }

    private function simpanDetail(int $idPesanan, array $item): void
    {
        $det = new DetailPesananModel();
        foreach ($item as $it) {
            $det->insert([
                'id_pesanan' => $idPesanan, 'id_menu' => $it['id_menu'],
                'jumlah' => $it['jumlah'], 'subtotal' => $it['harga'] * $it['jumlah'],
            ]);
        }
    }

    public function detail(int $id)
    {
        $p = $this->pesanan->lengkap($id);
        if (! $p) {
            return redirect()->to('/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('pesanan/detail', [
            'judul' => 'Detail Pesanan #' . $id, 'p' => $p,
            'items' => (new DetailPesananModel())->byPesanan($id),
            'bayar' => (new PembayaranModel())->byPesanan($id),
        ]);
    }

    public function ubah(int $id)
    {
        $p = $this->pesanan->lengkap($id);
        if (! $p) {
            return redirect()->to('/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }
        $items = old('id_menu') ? [] : (new DetailPesananModel())->byPesanan($id);
        foreach ((array) old('id_menu') as $i => $mid) {
            $items[] = ['id_menu' => $mid, 'jumlah' => old('jumlah')[$i] ?? 1];
        }

        return view('pesanan/form', $this->formData($p, $items) + ['judul' => 'Ubah Pesanan #' . $id, 'aksi' => 'pesanan/update/' . $id]);
    }

    public function update(int $id)
    {
        $p = $this->pesanan->find($id);
        if (! $p) {
            return redirect()->to('/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }
        $errors = [];
        if (! $this->validate($this->aturan(false))) {
            $errors = $this->validator->getErrors();
        }
        [$item, $errItem] = $this->bacaItem();
        $errors = array_merge($errors, $errItem);
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db = db_connect();
        $db->transStart();
        $this->simpanPelanggan((int) $p['id_pelanggan']);
        $total = 0;
        foreach ($item as $it) {
            $total += $it['harga'] * $it['jumlah'];
        }
        $this->pesanan->update($id, [
            'tanggal_pengantaran' => $this->request->getPost('tanggal_pengantaran'),
            'status_pesanan'      => $this->request->getPost('status_pesanan'),
            'total_harga'         => $total,
        ]);
        $db->table('detail_pesanan')->where('id_pesanan', $id)->delete();
        $this->simpanDetail($id, $item);
        $db->transComplete();

        return redirect()->to('/pesanan/detail/' . $id)->with('success', 'Data pesanan berhasil diperbarui.');
    }

    /** Pembaruan cepat status pesanan (diproses / diantar / selesai) dari halaman detail. */
    public function status(int $id)
    {
        if (! $this->validate(['status_pesanan' => 'required|in_list[diproses,diantar,selesai]'])) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }
        $this->pesanan->update($id, ['status_pesanan' => $this->request->getPost('status_pesanan')]);

        return redirect()->to('/pesanan/detail/' . $id)->with('success', 'Status pesanan diperbarui.');
    }

    public function hapus(int $id)
    {
        $this->pesanan->delete($id); // detail & pembayaran ikut terhapus (ON DELETE CASCADE)

        return redirect()->to('/pesanan')->with('success', 'Pesanan #' . $id . ' berhasil dihapus.');
    }
}
