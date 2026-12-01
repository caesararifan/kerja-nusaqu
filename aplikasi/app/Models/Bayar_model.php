<?php

namespace App\Models;

use CodeIgniter\Model;

class Bayar_model extends Model
{
    protected $table = 'bayar_kasbon';

    public function getBayar()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }

    public function getBayarpertanggal($tgl1,$tgl2)
    {
        return $this->db->table($this->table)
        ->select('nama_ptk,nip,nama_jenis_ptk,nominal_bayar,tgl_bayar')
        ->join('kasbon_karyawan','kasbon_karyawan.id_kasbon_karyawan = bayar_kasbon.id_kasbon_karyawan')
        ->join('t_ptk','t_ptk.id_ptk = kasbon_karyawan.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('tgl_bayar >=', $tgl1)
        ->where('tgl_bayar <=', $tgl2)
        ->get()->getResultArray();
    }

    public function getBayaraktifuser($id)
    {
        return $this->db->table($this->table)
        ->where('id_kasbon_karyawan', $id)
        ->get()->getResultArray();
    }
    
    public function saveBayar($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insertBatch($data);
    }

    public function editBayar($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_bayar_kasbon', $id);
        return $builder->update($data);
    }
    public function hapusBayar($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_bayar_kasbon' => $id]);
    }
}
