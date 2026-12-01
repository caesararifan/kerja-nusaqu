<?php

namespace App\Models;

use CodeIgniter\Model;

class Kasbon_model extends Model
{
    protected $table = 'kasbon';

    public function getKasbon($id_kary)
    {
        return $this->db->table($this->table)
        ->orderBy('id_kasbon', 'Desc')
        ->where('id_ptk', $id_kary)
        ->get()->getResultArray();
    }
    public function getKasbonajuan()
    {
        return $this->db->table($this->table)
        ->select('kasbon.id_ptk as id_ptk,id_kasbon,nama_ptk,tgl_kasbon,tgl_approve,kasbon.nominal as nominal,keterangan,sts_kasbon,tgl_approve_line,bulanan,sts_kasbon_line,usulan_tenor')
        ->join('t_ptk','t_ptk.id_ptk = kasbon.id_ptk')
        ->orderBy('id_kasbon', 'Desc')
        ->where('sts_kasbon', 1)
        ->get()->getResultArray();
    } 
    public function getKasbontgl($tgl1,$tgl2)
    {
        return $this->db->table($this->table)
        ->select('kasbon.id_ptk as id_ptk,id_kasbon,nama_ptk,tgl_kasbon,tgl_approve,kasbon.nominal as nominal,keterangan,sts_kasbon,tgl_approve_line,bulanan,sts_kasbon_line,usulan_tenor')
        ->join('t_ptk','t_ptk.id_ptk = kasbon.id_ptk')
        ->orderBy('id_kasbon', 'Desc')
        ->where('sts_kasbon', 2)
        ->where('tgl_kasbon >=', $tgl1)
        ->where('tgl_kasbon <=', $tgl2)
        ->get()->getResultArray();
    }
    public function getKasbonrejecttgl($tgl1,$tgl2)
    {
        return $this->db->table($this->table)
        ->select('kasbon.id_ptk as id_ptk,id_kasbon,nama_ptk,tgl_kasbon,tgl_approve,kasbon.nominal as nominal,keterangan,sts_kasbon,tgl_approve_line,bulanan,sts_kasbon_line,usulan_tenor')
        ->join('t_ptk','t_ptk.id_ptk = kasbon.id_ptk')
        ->orderBy('id_kasbon', 'Desc')
        ->where('sts_kasbon', 3)
        ->where('tgl_kasbon >=', $tgl1)
        ->where('tgl_kasbon <=', $tgl2)
        ->get()->getResultArray();
    }
    public function getKasbonperpegawai($id)
    {
        return $this->db->table($this->table)
        ->select('kasbon.id_ptk as id_ptk,id_kasbon,nama_ptk,tgl_kasbon,tgl_approve,kasbon.nominal as nominal,keterangan,sts_kasbon,tgl_approve_line,bulanan,sts_kasbon_line,usulan_tenor')
        ->join('t_ptk','t_ptk.id_ptk = kasbon.id_ptk')
        ->orderBy('id_kasbon', 'Desc')
        ->where('kasbon.id_ptk', $id)
        ->get()->getResultArray();
    }
    public function getKasbonapproveman($id)
    {
        return $this->db->table($this->table)
        ->select('kasbon.id_ptk as id_ptk,id_kasbon,nama_ptk,tgl_kasbon,tgl_approve,kasbon.nominal as nominal,keterangan,sts_kasbon,tgl_approve_line,bulanan,sts_kasbon_line,usulan_tenor')
        ->join('t_ptk', 't_ptk.id_ptk = kasbon.id_ptk')
        ->join('manajer_line','manajer_line.id_ptk = kasbon.id_ptk')
        ->join('manajer','manajer.id_manajer = manajer_line.id_manajer')
        ->orderBy('id_kasbon', 'asc')
        ->where('sts_kasbon_line', 1)
        ->where('manajer_line.id_manajer', $id)
        ->get()->getResultArray();
    }

    public function saveKasbon($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function editKasbon($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_kasbon', $id);
        return $builder->update($data);
    }


    public function hapusKasbon($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_kasbon' => $id]);
    }

    
}
