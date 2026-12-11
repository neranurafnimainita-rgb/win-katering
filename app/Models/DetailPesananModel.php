<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPesananModel extends Model
{
    protected $table         = 'detail_pesanan';
    protected $primaryKey    = 'id_detail';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_pesanan', 'id_menu', 'jumlah', 'subtotal'];

    public function byPesanan(int $idPesanan): array
    {
        return $this->select('detail_pesanan.*, menu.nama_menu, menu.harga')
            ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
            ->where('id_pesanan', $idPesanan)
            ->orderBy('id_detail')
            ->findAll();
    }
}
