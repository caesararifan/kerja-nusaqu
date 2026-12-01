<?php

namespace App\Models;

use CodeIgniter\Model;

class Ajuanlibur_model extends Model
{
    protected $table = 'ajuan_libur_pengganti';

    public function getAjuanliburkaryawan($id_kary,$thn)
    {
        return $this->db->table($this->table)
        ->select('id_libur,nama_ptk,ajuan_libur_pengganti.id_ptk as id_ptk,jml_libur,tgl_libur,tgl_akhirlibur,alasan,sts_approve_manajer,sts_approve,no_hp,tgl_approve,nama,tgl_approve_line,id_user_line')
        ->join('t_user', 't_user.id_user = ajuan_libur_pengganti.id_user','LEFT')
        ->join('t_ptk', 't_ptk.id_ptk = ajuan_libur_pengganti.id_ptk')
        ->orderBy('id_libur', 'asc')
        ->where('ajuan_libur_pengganti.id_ptk', $id_kary)
        ->where('Year(tgl_libur)', $thn)
        ->get()->getResultArray();
    }
    public function getAjuanliburapprove()
    {
        return $this->db->table($this->table)
        ->select('id_libur,nama_ptk,ajuan_libur_pengganti.id_ptk as id_ptk,jml_libur,tgl_libur,tgl_akhirlibur,alasan,sts_approve_manajer,sts_approve,no_hp,tgl_approve,tgl_approve_line,id_user_line')
        ->join('t_ptk', 't_ptk.id_ptk = ajuan_libur_pengganti.id_ptk')
        ->orderBy('id_libur', 'asc')
        ->where('sts_approve', 1)
        ->where('sts_approve_manajer', 2)
        ->where('Year(tgl_libur)', date('Y'))
        ->get()->getResultArray();
    } 
    public function getAjuanliburapprovebulan($bln)
    {
        return $this->db->table($this->table)
        ->select('id_libur,nama_ptk,ajuan_libur_pengganti.id_ptk as id_ptk,jml_libur,tgl_libur,tgl_akhirlibur,alasan,sts_approve_manajer,sts_approve,no_hp,tgl_approve,tgl_approve_line,id_user_line')
        ->join('t_ptk', 't_ptk.id_ptk = ajuan_libur_pengganti.id_ptk')
        ->orderBy('id_libur', 'asc')
        ->where('sts_approve', 2)
        ->where('sts_approve_manajer', 2)
        ->where('Year(tgl_libur)', date('Y'))
        ->where('MONTH(tgl_libur)', $bln)
        ->get()->getResultArray();
    }
    public function getAjuanliburrejectbulan($bln)
    {
        return $this->db->table($this->table)
        ->select('id_libur,nama_ptk,ajuan_libur_pengganti.id_ptk as id_ptk,jml_libur,tgl_libur,tgl_akhirlibur,alasan,sts_approve_manajer,sts_approve,no_hp,tgl_approve,tgl_approve_line,id_user_line')
        ->join('t_ptk', 't_ptk.id_ptk = ajuan_libur_pengganti.id_ptk')
        ->orderBy('id_libur', 'asc')
        ->where('sts_approve_manajer', 3)
        ->where('Year(tgl_libur)', date('Y'))
        ->where('MONTH(tgl_libur)', $bln)
        ->get()->getResultArray();
    }
    public function getAjuanliburbulantahun($bln, $thn)
    {
        return $this->db->table($this->table)
        ->select('id_libur,nama_ptk,ajuan_libur_pengganti.id_ptk as id_ptk,jml_libur,tgl_libur,tgl_akhirlibur,alasan,sts_approve_manajer,sts_approve,no_hp,tgl_approve,tgl_approve_line,id_user_line')
        ->join('t_ptk', 't_ptk.id_ptk = ajuan_libur_pengganti.id_ptk')
        ->orderBy('id_libur', 'asc')
        ->where('sts_approve', 2)
        ->where('Year(tgl_libur)', $thn)
        ->where('MONTH(tgl_libur)', $bln)
        ->get()->getResultArray();
    }
    public function getAjuanliburapproveman($id)
    {
        return $this->db->table($this->table)
        ->select('id_libur,nama_ptk,ajuan_libur_pengganti.id_ptk as id_ptk,jml_libur,tgl_libur,tgl_akhirlibur,alasan,sts_approve_manajer')
        ->join('t_ptk', 't_ptk.id_ptk = ajuan_libur_pengganti.id_ptk')
        ->join('manajer_line','manajer_line.id_ptk = ajuan_libur_pengganti.id_ptk')
        ->join('manajer','manajer.id_manajer = manajer_line.id_manajer')
        ->orderBy('id_libur', 'asc')
        ->where('sts_approve_manajer', 1)
        ->where('manajer_line.id_manajer', $id)
        ->where('Year(tgl_libur)', date('Y'))
        ->get()->getResultArray();
    }
    
    public function saveAjuanlibur($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function editAjuanlibur($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_libur', $id);
        return $builder->update($data);
    }


    public function hapusAjuanlibur($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_libur' => $id]);
    }

    
}
