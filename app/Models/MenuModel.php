<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table         = 'menu';
    protected $primaryKey    = 'id_menu';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_menu', 'kategori', 'harga', 'status_menu'];
}
