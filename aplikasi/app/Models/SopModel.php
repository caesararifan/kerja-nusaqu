<?php

namespace App\Models;

use CodeIgniter\Model;

class SopModel extends Model
{
    protected $table            = 'sop';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'judul',
        'deskripsi',
        'file_path',
        'kategori_id',
        'created_by',
        'created_at',
        'updated_at'
    ];

    // otomatis isi created_at & updated_at
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
