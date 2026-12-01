<?php

namespace App\Models;

use CodeIgniter\Model;

class Skala_model extends Model
{
    protected $table = 'skala';

    public function getSkala($id)
    {
        return $this->db->table($this->table)
        ->where('id_kpi', $id)
        ->get()->getResultArray();
    }
   
    public function saveSkala($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
   
    public function editSkala($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_skala', $id);
        return $builder->update($data);
    }
    public function hapusSkala($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_skala' => $id]);
    }

}
