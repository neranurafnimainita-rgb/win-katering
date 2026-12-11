<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table         = 'pesanan';
    protected $primaryKey    = 'id_pesanan';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'id_pelanggan', 'id_pengguna', 'tanggal_pesan', 'tanggal_pengantaran', 'total_harga', 'status_pesanan',
    ];

    private const TERBAYAR = '(SELECT COALESCE(SUM(jumlah_bayar - kembalian), 0) FROM pembayaran WHERE pembayaran.id_pesanan = pesanan.id_pesanan) AS terbayar';

    /** Daftar pesanan + pelanggan + jumlah yang sudah terbayar; bisa dicari berdasarkan nama/telepon/nomor. */
    public function daftar(?string $cari = null): array
    {
        $b = $this->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.no_telepon, ' . self::TERBAYAR, false)
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.id_pelanggan');
        if ($cari !== null && $cari !== '') {
            $b->groupStart()
                ->like('pelanggan.nama_pelanggan', $cari)
                ->orLike('pelanggan.no_telepon', $cari)
                ->orWhere('pesanan.id_pesanan', ctype_digit($cari) ? (int) $cari : 0)
                ->groupEnd();
        }

        return $b->orderBy('pesanan.id_pesanan', 'DESC')->findAll();
    }

    public function lengkap(int $id): ?array
    {
        return $this->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.no_telepon, pelanggan.alamat, pengguna.nama_pengguna, ' . self::TERBAYAR, false)
            ->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.id_pelanggan')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pengguna')
            ->where('pesanan.id_pesanan', $id)->first();
    }
}
