<?php

namespace App\Models;

use CodeIgniter\Model;

class Line_model extends Model
{
    protected $table = 'manajer_line';

    public function getLine($id)
    {
        return $this->db->table($this->table)
        ->join('t_ptk','t_ptk.id_ptk = manajer_line.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('id_manajer',$id)
        ->get()->getResultArray();
    }
   
    public function saveLine($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insertBatch($data);
    }
   
    public function editLine($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_line', $id);
        return $builder->update($data);
    }
    public function hapusLine($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_line' => $id]);
    }
    public function hapusLineall($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_manajer' => $id]);
    }
    public function hapusLinekosong()
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_manajer' => 0]);
    }

}
