<?php

namespace App\Models;

use CodeIgniter\Model;

class Potongum_model extends Model
{
    protected $table = 'potong_uangmakan';

    public function getPotongum()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }
   
    public function savePotongum($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
   
    public function editPotongum($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_potong', $id);
        return $builder->update($data);
    }
    public function hapusPotongum($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_potong' => $id]);
    }

}
