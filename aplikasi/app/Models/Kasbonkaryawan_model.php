<?php

namespace App\Models;

use CodeIgniter\Model;

class Kasbonkaryawan_model extends Model
{
    protected $table = 'kasbon_karyawan';

    public function getKasbonkaryawan($id_kary)
    {
        return $this->db->table($this->table)
        ->select('kasbon_karyawan.id_ptk as id_ptk,id_ajuan_kasbon,id_kasbon_karyawan,tgl_approve,nominal_kasbon,tenor,nominal_bulanan,tgl_kasbon,keterangan,id_kasbon')
        ->orderBy('id_kasbon_karyawan', 'Desc')
        ->join('kasbon','kasbon.id_kasbon = kasbon_karyawan.id_ajuan_kasbon')
        ->where('kasbon_karyawan.id_ptk', $id_kary)
        ->get()->getResultArray();
    }
    public function getKasbonaktif($id_kary)
    {
        return $this->db->table($this->table)
        
        ->join('kasbon','kasbon.id_kasbon = kasbon_karyawan.id_ajuan_kasbon')
        ->where('kasbon_karyawan.id_ptk', $id_kary)
        ->where('sts_bayarkasbon', NULL)
        ->get()->getResultArray();
    }
    public function getKasbonkaryawanaktif()
    {
        return $this->db->table($this->table)
        ->select('kasbon_karyawan.id_ptk as id_ptk,id_ajuan_kasbon,nama_ptk,id_kasbon_karyawan,tgl_approve,nominal_kasbon,tenor,nominal_bulanan,sts_bayarkasbon')
        ->orderBy('id_kasbon_karyawan', 'Desc')
        ->join('t_ptk','t_ptk.id_ptk = kasbon_karyawan.id_ptk')
        ->join('kasbon','kasbon.id_kasbon = kasbon_karyawan.id_ajuan_kasbon')
        ->where('sts_bayarkasbon', NULL)
        ->get()->getResultArray();
    }
     
    public function getKasbonkaryawantgl($tgl1,$tgl2)
    {
        return $this->db->table($this->table)
        ->select('kasbon_karyawan.id_ptk as id_ptk,id_ajuan_kasbon,id_kasbon_karyawan,nama_ptk,tgl_approve,nominal_kasbon,tenor,nominal_bulanan')
        ->join('t_ptk','t_ptk.id_ptk = kasbon_karyawan.id_ptk')
        ->join('kasbon','kasbon.id_kasbon = kasbon_karyawan.id_ajuan_kasbon')
        ->orderBy('tgl_kasbon', 'Desc')
        ->where('tgl_kasbon >=', $tgl1)
        ->where('tgl_kasbon <=', $tgl2)
        ->get()->getResultArray();
    }
    public function saveKasbonkaryawan($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function editKasbonkaryawan($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_kasbon_karyawan', $id);
        return $builder->update($data);
    }


    public function hapusKasbonkaryawan($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_kasbon_karyawan' => $id]);
    }

    
}
