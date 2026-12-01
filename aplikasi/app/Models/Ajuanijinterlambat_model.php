<?php

namespace App\Models;

use CodeIgniter\Model;

class Ajuanijinterlambat_model extends Model
{
    protected $table = 'ajuan_ijin_terlambat';

    public function getAjuanijinterlambat($id)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,jam_datang')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin_terlambat.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('ajuan_ijin_terlambat.id_ptk', $id)
        ->get()->getResultArray();
    }
    
    public function getAjuanterlambat()
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,jam_datang,no_hp')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin_terlambat.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('ajuan_ijin_terlambat.sts_ajuan', 1)
        ->get()->getResultArray();
    }
    public function getAjuanijinterlambattgl($tgl1,$tgl2)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('ajuan_ijin.tgl_pengajuan >=', $tgl1)
        ->where('ajuan_ijin.tgl_pengajuan <=', $tgl2)
        ->where('ajuan_ijin.sts_ajuan', 2)
        ->get()->getResultArray();
    }
    public function getAjuanijinterlambatapprove()
    { 
        return $this->db->table($this->table)
        ->select('ajuan_ijin_terlambat.id_ptk as id_ptk, t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,jam_datang')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin_terlambat.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('ajuan_ijin_terlambat.sts_ajuan', 2)
        ->get()->getResultArray();
    } 
    public function getAjuanijinterlambatperpegawai($id)
    {
        return $this->db->table($this->table)
        ->select('ajuan_ijin.id_ptk as id_ptk, t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,t_anggota_shift.id_shift as id_shift,jam_pulang,file')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_anggota_shift', 'ajuan_ijin.id_ptk = t_anggota_shift.id_ptk')
        ->join('r_shift', 't_anggota_shift.id_shift = r_shift.id_shift')
        ->where('ajuan_ijin.sts_ajuan', 2)
        ->where('ajuan_ijin.id_ptk', $id)
        ->get()->getResultArray();
    } 
    
    public function saveAjuanijinterlambat($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    } 
    public function saveAjuanijinterlambatmasal($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insertBatch($data);
    }

    public function editAjuanijinterlambat($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_ajuan', $id);
        return $builder->update($data);
    }
    public function hapusAjuanijinterlambat($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_ajuan' => $id]);
    }
}
