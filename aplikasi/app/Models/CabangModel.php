<?php

namespace App\Models;

use CodeIgniter\Model;

class CabangModel extends Model
{
    protected $table      = 'cabang';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'nama_cabang',
        'alamat',
        'kota',
        'telepon',
        'status',
        'lat',
        'lng'
    ];    

    // Tambahan: ambil data aktif saja
    public function getActiveCabang()
    {
        return $this->where('status', 'aktif')->findAll();
    }

    // Tambahan: method getCabang agar controller lama tetap jalan
    public function getCabang()
    {
        return $this->findAll(); // ambil semua data cabang tanpa filter
    }
}
 