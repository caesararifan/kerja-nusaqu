<?php

namespace App\Controllers;
use App\Models\Kasbonkaryawan_model;
use App\Models\Bayar_model;

use CodeIgniter\Controller;
date_default_timezone_set('Asia/Jakarta');
class Kasbonaktif extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbonkaryawan_model;
        $m_bayar = new Bayar_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Kasbon Aktif',
            'nav' => 'Kasbonaktif'
        );

        //cek apakah ada kasbon aktif
        $db = \Config\Database::connect();
        $builder = $db->table('kasbon_karyawan');
        $builder->where('id_ptk', $id);
        $builder->where('sts_bayarkasbon', NULL);
        $all =  $builder->countAllResults();
        if($all>0){
            //kasbon aktif berdasarkan id ptk
            $db = \Config\Database::connect();
            $query = $db->query("SELECT id_kasbon_karyawan FROM kasbon_karyawan where id_ptk='$id' and sts_bayarkasbon is NULL");
            $row = $query->getRow();
            $id_kasbon_karyawan = $row->id_kasbon_karyawan;
        }else{
            $id_kasbon_karyawan = 0;
        }
        

        $data = array(
            'getKasbonkaryawan' => $model->getKasbonaktif($id),
            'getBayar' => $m_bayar->getBayaraktifuser($id_kasbon_karyawan)
        );
      
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/kasbonaktifuser', $data);
        echo view('index/footer');
    }
    
    
}
