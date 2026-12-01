<?php

namespace App\Models;

use CodeIgniter\Model;

class Ajuanijin_model extends Model
{
    protected $table = 'ajuan_ijin';

    public function getAjuanijin($id)
    {
        return $this->db->table($this->table)
            ->select("
                t_ptk.id_jenis_ptk AS id_jenis_ptk,
                nip,
                nik,
                nama_ptk,
                nama_jenis_ptk,
                COALESCE(ajuan_ijin.tgl_mulai, ajuan_ijin.tgl_pengajuan) AS tgl_mulai,
                COALESCE(ajuan_ijin.tgl_selesai, ajuan_ijin.tgl_pengajuan) AS tgl_selesai,
                tgl_approve,
                tgl_pengajuan,
                alasan,
                id_ajuan,
                sts_ajuan,
                file,
                sts_ijin
            ")
            ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin.id_ptk')
            ->join('r_jenis_ptk','r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
            ->where('ajuan_ijin.id_ptk', $id)
            ->orderBy('tgl_pengajuan', 'DESC')
            ->get()
            ->getResultArray();
    }

    
    public function getAjuan()
    {
        return $this->db->table($this->table)
            ->select("
                ajuan_ijin.id_ptk AS id_ptk,
                t_ptk.id_jenis_ptk AS id_jenis_ptk,
                nip,
                nomor_absensi,
                nik,
                nama_ptk,
                nama_jenis_ptk,

                ajuan_ijin.tgl_pengajuan,

                COALESCE(ajuan_ijin.tgl_mulai, ajuan_ijin.tgl_pengajuan) AS tgl_mulai,
                COALESCE(ajuan_ijin.tgl_selesai, ajuan_ijin.tgl_pengajuan) AS tgl_selesai,

                tgl_approve,
                alasan,
                id_ajuan,
                sts_ajuan,
                file,
                sts_ijin,
                no_hp
            ")
            ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin.id_ptk')
            ->join('r_jenis_ptk','r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
            ->where('ajuan_ijin.sts_ajuan', 1)
            ->orderBy('tgl_pengajuan', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAjuanijintgl($tgl1,$tgl2)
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
    public function getAjuanijinapprove()
    { 
        return $this->db->table($this->table)
        ->select('ajuan_ijin.id_ptk as id_ptk, t_ptk.id_jenis_ptk as id_jenis_ptk,nip,nik,nama_ptk,nama_jenis_ptk,tgl_pengajuan,tgl_approve,alasan,id_ajuan,sts_ajuan,sts_ijin,file')
        ->join('t_ptk','t_ptk.id_ptk = ajuan_ijin.id_ptk')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('ajuan_ijin.sts_ajuan', 2)
        ->get()->getResultArray();
    } 
    public function getAjuanijinperpegawai($id)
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
    
    public function saveAjuanijin($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    } 
    public function saveAjuanijinmasal($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insertBatch($data);
    }

    public function editAjuanijin($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_ajuan', $id);
        return $builder->update($data);
    }
    public function hapusAjuanijin($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_ajuan' => $id]);
    }
}
