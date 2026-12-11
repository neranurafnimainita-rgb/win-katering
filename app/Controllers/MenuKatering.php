<?php

namespace App\Controllers;

use App\Models\MenuModel;

/** Use case: Mengelola Menu Katering (tambah, ubah, hapus). */
class MenuKatering extends BaseController
{
    private MenuModel $menu;

    public function __construct()
    {
        $this->menu = new MenuModel();
    }

    private function aturan(): array
    {
        return [
            'nama_menu'   => ['label' => 'Nama menu', 'rules' => 'required|min_length[3]|max_length[50]'],
            'kategori'    => ['label' => 'Deskripsi', 'rules' => 'required|min_length[5]|max_length[255]'],
            'harga'       => ['label' => 'Harga', 'rules' => 'required|numeric|greater_than[0]|less_than[100000000]'],
            'status_menu' => ['label' => 'Status menu', 'rules' => 'required|in_list[tersedia,habis]'],
        ];
    }

    public function index()
    {
        $cari = trim((string) $this->request->getGet('cari'));
        $q    = $this->menu->orderBy('nama_menu');
        if ($cari !== '') {
            $q->groupStart()->like('nama_menu', $cari)->orLike('kategori', $cari)->groupEnd();
        }

        return view('menu/index', ['judul' => 'Data Menu Katering', 'daftar' => $q->findAll(), 'cari' => $cari]);
    }

    public function tambah()
    {
        return view('menu/form', ['judul' => 'Tambah Menu', 'menu' => null, 'aksi' => 'menu/simpan']);
    }

    public function simpan()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->menu->insert($this->request->getPost(['nama_menu', 'kategori', 'harga', 'status_menu']));

        return redirect()->to('/menu')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function ubah(int $id)
    {
        $m = $this->menu->find($id);
        if (! $m) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }

        return view('menu/form', ['judul' => 'Ubah Menu', 'menu' => $m, 'aksi' => 'menu/update/' . $id]);
    }

    public function update(int $id)
    {
        if (! $this->menu->find($id)) {
            return redirect()->to('/menu')->with('error', 'Menu tidak ditemukan.');
        }
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->menu->update($id, $this->request->getPost(['nama_menu', 'kategori', 'harga', 'status_menu']));

        return redirect()->to('/menu')->with('success', 'Menu berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $dipakai = db_connect()->table('detail_pesanan')->where('id_menu', $id)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->to('/menu')->with('error', 'Menu tidak dapat dihapus karena sudah dipakai pada pesanan. Ubah statusnya menjadi "habis" saja.');
        }
        $this->menu->delete($id);

        return redirect()->to('/menu')->with('success', 'Menu berhasil dihapus.');
    }
}
