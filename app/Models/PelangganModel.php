<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table         = 'pelanggan';
    protected $primaryKey    = 'id_pelanggan';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_pelanggan', 'no_telepon', 'alamat'];
}
