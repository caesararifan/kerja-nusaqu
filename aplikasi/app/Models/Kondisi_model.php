<?php

namespace App\Models;

use CodeIgniter\Model;

class Kondisi_model extends Model
{
    protected $table = 'r_kondisi';

    public function getKondisi()
    {
        return $this->db->table($this->table)
        ->orderBy('id_kondisi', 'asc')
        ->get()->getResultArray();
    }

    public function saveKondisi($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function editKondisi($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_kondisi', $id);
        return $builder->update($data);
    }


    public function hapusKondisi($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_kondisi' => $id]);
    }

    
}
