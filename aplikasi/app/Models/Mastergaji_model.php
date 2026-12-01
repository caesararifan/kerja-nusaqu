<?php

namespace App\Models;

use CodeIgniter\Model;

class Mastergaji_model extends Model
{
    protected $table = 'master_gaji';

    public function getMastergaji()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }
    
    public function saveMastergaji($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insertBatch($data);
    }
   
    public function editMastergaji($data, $id, $thn)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_ptk', $id);
        $builder->where('tahun', $thn);
        return $builder->update($data);
    }
    public function hapusMastergaji($id,$thn)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_ptk' => $id, 'tahun' => $thn]);
    }

}
