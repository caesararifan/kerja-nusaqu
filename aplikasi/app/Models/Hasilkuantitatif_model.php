<?php

namespace App\Models;

use CodeIgniter\Model;

class Hasilkuantitatif_model extends Model
{
    protected $table = 'hasil_kpi_kuantitatif';

    public function getKpihasil()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }
   
    public function saveKpihasil($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
    public function saveKpihasilall($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insertBatch($data);
    }
    public function editKpihasilall($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->updateBatch($data, ['id_ptk', 'bln', 'thn', 'id_kpi']);
    }
    public function editKpihasil($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_hasil', $id);
        return $builder->update($data);
    }
    public function hapusKpihasil($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_hasil' => $id]);
    }

}
