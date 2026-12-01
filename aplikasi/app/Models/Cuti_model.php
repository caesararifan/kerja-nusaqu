<?php

namespace App\Models;

use CodeIgniter\Model;

class Cuti_model extends Model
{
    protected $table = 'cuti';

    public function getCutikaryawan($id_kary,$thn)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('cuti.id_ptk', $id_kary)
        ->where('Year(tgl_cuti)', $thn)
        ->get()->getResultArray();
    }
    public function getCutiapprove()
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('sts_approve', 1)
       
        ->get()->getResultArray();
    } 
    public function getCutiapprovebulan($bln)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('sts_approve', 2)
       
        ->where('Year(tgl_cuti)', date('Y'))
        ->where('MONTH(tgl_cuti)', $bln)
        ->get()->getResultArray();
    }
    public function getCutirejectbulan($bln)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('sts_approve', 3)
        ->where('Year(tgl_cuti)', date('Y'))
        ->where('MONTH(tgl_cuti)', $bln)
        ->get()->getResultArray();
    }
    public function getCutiapproveman($id)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('manajer_line','manajer_line.id_ptk = cuti.id_ptk')
        ->join('manajer','manajer.id_manajer = manajer_line.id_manajer') 
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->where('sts_approve_manajer', 1)
        ->where('manajer_line.id_manajer', $id)
        ->where('Year(tgl_cuti)', date('Y'))
        ->orderBy('id_cuti', 'asc')
        ->get()->getResultArray();
    }
    public function getCutiapprovespv($id)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('sts_approve_spv', 1)
        ->where('id_divisi', $id)
        ->where('Year(tgl_cuti)', date('Y'))
        ->get()->getResultArray();
    }
    
    public function getCutibulan($bln)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('MONTH(tgl_cuti)', $bln)
        ->where('Year(tgl_cuti)', date('Y'))
        ->get()->getResultArray();
    }
    public function getCutibulanthn($bln,$thn)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('MONTH(tgl_cuti)', $bln)
        ->where('Year(tgl_cuti)', $thn)
        ->get()->getResultArray();
    }
    public function getCutiperpegawai($id)
    {
        return $this->db->table($this->table)
        ->join('t_ptk', 't_ptk.id_ptk = cuti.id_ptk')
        ->join('r_cuti', 'r_cuti.id_refcuti = cuti.id_refcuti','LEFT')
        ->orderBy('id_cuti', 'asc')
        ->where('cuti.id_ptk', $id)
        ->where('sts_approve', 2)
        ->where('Year(tgl_cuti)', date('Y'))
        ->get()->getResultArray();
    }

    public function saveCuti($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function editCuti($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_cuti', $id);
        return $builder->update($data);
    }


    public function hapusCuti($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_cuti' => $id]);
    }

    
}
