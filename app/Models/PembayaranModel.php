<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id_pembayaran';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'id_pesanan', 'id_pengguna', 'tanggal_bayar', 'jenis_pembayaran', 'metode_bayar',
        'total_tagihan', 'jumlah_bayar', 'sisa_bayar', 'kembalian', 'status_pembayaran',
    ];

    public function byPesanan(int $idPesanan): array
    {
        return $this->where('id_pesanan', $idPesanan)->orderBy('id_pembayaran')->findAll();
    }

    /** Uang yang benar-benar diterima untuk sebuah pesanan (jumlah bayar dikurangi kembalian). */
    public function terbayar(int $idPesanan): float
    {
        $row = $this->select('COALESCE(SUM(jumlah_bayar - kembalian), 0) AS total', false)->where('id_pesanan', $idPesanan)->first();

        return (float) ($row['total'] ?? 0);
    }
}
