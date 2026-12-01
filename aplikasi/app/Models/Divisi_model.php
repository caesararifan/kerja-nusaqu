<?php

namespace App\Models;

use CodeIgniter\Model;

class Divisi_model extends Model
{
    protected $table = 'r_divisi';

    public function getDivisi()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }
    public function getDivisispv()
    {
        return $this->db->table($this->table)
        ->where('sts_spv', 1)
        ->get()->getResultArray();
    }
    public function saveDivisi($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
   
    public function editDivisi($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_divisi', $id);
        return $builder->update($data);
    }
    public function hapusDivisi($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_divisi' => $id]);
    }

}
