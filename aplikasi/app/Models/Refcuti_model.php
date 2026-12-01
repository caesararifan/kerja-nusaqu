<?php

namespace App\Models;

use CodeIgniter\Model;

class Refcuti_model extends Model
{
    protected $table = 'r_cuti';

    public function getRefcuti()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }
    
    public function saveRefcuti($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
   
    public function editRefcuti($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_refcuti', $id);
        return $builder->update($data);
    }
    public function hapusRefcuti($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_refcuti' => $id]);
    }

}
