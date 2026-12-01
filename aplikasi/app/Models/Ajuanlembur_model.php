<?php

namespace App\Models;

use CodeIgniter\Model;

class Ajuanlembur_model extends Model
{
    protected $table = 'ajuan_lembur';

    public function getAjuanlembur($id)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,jam1,jam2')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_lembur.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('ajuan_lembur.id_ptk', $id)
        ->orderBy('id_ajuan','DESC')
        ->get()->getResultArray();
    }
    public function getAjuanlemburjenis($id,$bln)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,jam1,jam2,ajuan_lembur.id_ptk as id_ptk')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_lembur.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('t_ptk.id_jenis_ptk', $id)
        ->where('MONTH(ajuan_lembur.tgl_pengajuan)', $bln)
        ->orderBy('id_ajuan','DESC')
        ->get()->getResultArray();
    }
    public function getAjuanlemburjenisall($bln)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,jam1,jam2,ajuan_lembur.id_ptk as id_ptk')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_lembur.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('MONTH(ajuan_lembur.tgl_pengajuan)', $bln)
        ->orderBy('id_ajuan','DESC')
        ->get()->getResultArray();
    }
    public function getAjuanlemburtgl($tgl1,$tgl2)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,tgl_approve_line,alasan,id_ajuan,sts_ajuan,jam1,jam2,nama,sts_approve_manajer,ajuan_lembur.id_user as id_user,id_user_line,ajuan_lembur.id_ptk as id_ptk')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_lembur.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_user','t_user.id_user = ajuan_lembur.id_user')
        ->where('ajuan_lembur.tgl_pengajuan >=', $tgl1)
        ->where('ajuan_lembur.tgl_pengajuan <=', $tgl2)
        ->where('ajuan_lembur.sts_ajuan', 2)
        ->get()->getResultArray();
    }
    public function getAjuan()
    {
        return $this->db->table($this->table)
        ->select('ajuan_lembur.id_ptk as id_ptk,t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,jam1,jam2,tgl_approve_line')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_lembur.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('ajuan_lembur.sts_ajuan', 1)
        ->get()->getResultArray();
    }
    public function getAjuanlemburapprove()
    {
        return $this->db->table($this->table)
        ->select('ajuan_lembur.id_ptk as id_ptk, t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,t_anggota_shift.id_shift as id_shift,jam_pulang,jam1,jam2')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_lembur.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_anggota_shift', 'ajuan_lembur.id_ptk = t_anggota_shift.id_ptk')
        ->join('r_shift', 't_anggota_shift.id_shift = r_shift.id_shift')
        ->where('ajuan_lembur.sts_ajuan', 2)
        ->get()->getResultArray();
    } 
    public function getAjuanlemburperpegawai($id)
    {
        return $this->db->table($this->table)
        ->select('ajuan_lembur.id_ptk as id_ptk, t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,t_anggota_shift.id_shift as id_shift,jam_pulang,jam1,jam2')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_lembur.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_anggota_shift', 'ajuan_lembur.id_ptk = t_anggota_shift.id_ptk')
        ->join('r_shift', 't_anggota_shift.id_shift = r_shift.id_shift')
        ->where('ajuan_lembur.sts_ajuan', 2)
        ->where('ajuan_lembur.id_ptk', $id)
        ->get()->getResultArray();
    } 
   
    public function saveAjuanlembur($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    } 
    public function saveAjuanlemburmasal($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insertBatch($data);
    }

    public function editAjuanlembur($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_ajuan', $id);
        return $builder->update($data);
    }
    public function hapusAjuanlembur($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_ajuan' => $id]);
    }
}
