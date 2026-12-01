<?php

namespace App\Models;

use CodeIgniter\Model;

class Kpikehadiran_model extends Model
{
    protected $table = 'kpi_kehadiran';

    public function getKpi()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }
   
    public function saveKpi($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
   
    public function editKpi($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_kpi', $id);
        return $builder->update($data);
    }
    public function hapusKpi($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_kpi' => $id]);
    }

}
