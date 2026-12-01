<?php

namespace App\Models;

use CodeIgniter\Model;

class SopKategoriModel extends Model
{
    protected $table            = 'sop_kategori';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'nama_kategori'
    ];
}
