<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table            = 'kegiatan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'kode',
        'projek',
        'deskripsi',
        'mulai',
        'pelaksanaan',
        'status',
        'pic',
        'rab',
        'realisasi_rab'
    ];

    // otomatis isi created_at & updated_at
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // 🔎 Ambil data dengan filter tanggal mulai
    public function getByTanggal($start = null, $end = null)
    {
        $builder = $this->builder();

        if ($start && $end) {
            $builder->where('mulai >=', $start);
            $builder->where('mulai <=', $end);
        } elseif ($start) {
            $builder->where('mulai', $start);
        }

        return $builder->get()->getResultArray();
    }
}
