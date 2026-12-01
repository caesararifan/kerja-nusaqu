<?php

namespace App\Models;

use CodeIgniter\Model;

class Liburpengganti_model extends Model
{
    protected $table = 'libur_pengganti';

    public function getLiburpengganti()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }
    public function getLiburpenggantiuser($id)
    {
        return $this->db->table($this->table)
        ->where('id_ptk', $id)
        ->where('YEAR(tgl_pengganti)', date('Y'))
        ->orderby('tgl_pengganti', 'desc')
        ->get()->getResultArray();
    }
    public function saveLiburpengganti($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
   
    public function editLiburpengganti($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_pengganti', $id);
        return $builder->update($data);
    }
    public function hapusLiburpengganti($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_pengganti' => $id]);
    }

}
