<?php

namespace App\Models;

use CodeIgniter\Model;

class History_model extends Model
{
    protected $table = 't_transaksi';

    public function getHistory($id)
    {
        return $this->db->table($this->table)
        ->join('t_barang', 't_barang.id_barang = t_transaksi.id_barang')
        ->orderBy('id_transaksi', 'asc')
        ->where('t_transaksi.id_barang', $id)
        ->get()->getResultArray();
    }

    public function getAsset()
    {
        return $this->db->table('t_barang')
        ->orderBy('id_barang', 'asc')
        ->get()->getResultArray();
    }
   
}
