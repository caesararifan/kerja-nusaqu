<?php

namespace App\Models;

use CodeIgniter\Model;

class Kpikuantitatif_model extends Model
{
    protected $table = 'kpi_kuantitatif';

    public function getKpi()
    {
        return $this->db->table($this->table)
        ->get()->getResultArray();
    }

    public function getKpidivisi($id)
    {
        return $this->db->table($this->table)
        ->where('id_divisi', $id)
        ->get()->getResultArray();
    }
    
    public function getKpidivisiByPtk($id_ptk)
    {
        $db = \Config\Database::connect();

        // Ambil id_divisi pegawai
        $pegawaiModel = new \App\Models\Pegawai_model();
        $divisi = $pegawaiModel->getDivisiByPtk($id_ptk);

        if ($divisi) {
            // Kalau ketemu divisi, ambil KPI sesuai divisi
            return $this->db->table($this->table)
                            ->where('id_divisi', $divisi['id_divisi'])
                            ->get()
                            ->getResultArray();
        }

        return [];
    }


    public function saveKpi($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }
   
    public function editKpi($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_kpi', $id);
        return $builder->update($data);
    }
    public function hapusKpi($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_kpi' => $id]);
    }

}
