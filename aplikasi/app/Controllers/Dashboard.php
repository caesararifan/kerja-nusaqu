<?php

namespace App\Controllers;
use App\Models\Absensi_model;
use App\Models\Point_model;
use App\Models\Totalpoint_model;

use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $model = new Absensi_model;
        $m_point = new Point_model;
        $m_totalpoint = new Totalpoint_model;
        $db = \Config\Database::connect();
        echo view('func');
        $tgl = date('Y-m-d');
        $bln = date('m');
        $thn = date('Y');
        $subQuery = $db->table('t_point')->select('id_ptk')->where('tgl_point', $tgl);
        //cek ptk yang tidak ada di tabel point dihari sekarang
        $builder = $db->table('tweb_pegawai_hadir');
        $builder->where('TANGGAL', $tgl);
        $builder->where('STATUS', 0);
        $builder->whereNotIn('ID_PEGAWAI', $subQuery);

        $all =  $builder->countAllResults();

        if($all>0){
            $builder1 = $db->table('tweb_pegawai_hadir');
            $builder1->where('TANGGAL', $tgl);
            $builder1->where('STATUS', 0);
            $builder1->whereNotIn('ID_PEGAWAI', $subQuery);
            $query = $builder1->get();
            foreach ($query->getResult() as $row) {
                $id_ptk = $row->ID_PEGAWAI;
                $sts = sts_absen($id_ptk,$tgl);
                if($sts=='Masuk'){
                    $point =10;
                }elseif($sts=='Terlambat'){
                    $point =5;
                }

                $data = array(
                    'id_ptk' => $id_ptk,
                    'tgl_point' => $tgl,
                    'nilai' => $point
                );
                
                //cek apakah di tabel point hari ini sudah pernah ada
                $builderpoint = $db->table('t_point');
                $builderpoint->where('tgl_point', $tgl);
                $builderpoint->where('id_ptk', $id_ptk);
                $allpoint =  $builderpoint->countAllResults();

                //cek apakah ptk ada di tabel total di bulan berjalan
                $builder2 = $db->table('t_total_point');
                $builder2->where('bln', $bln);
                $builder2->where('thn', $thn);
                $builder2->where('id_ptk', $id_ptk);
                $all2 =  $builder2->countAllResults();

                if($allpoint==0){
                    if($all2>0){
                        //cek total point terakhir
                        $querypoint = $db->query("SELECT jml_point FROM t_total_point where id_ptk='$id_ptk' and bln='$bln' and thn='$thn'");
                        $rowpoint = $querypoint->getRow();
                        $totpoint = $rowpoint->jml_point;
                        $pointbaru = $totpoint + $point;
                        $datatotal = array(
                            'jml_point' => $pointbaru
                        );
                        $success1 = $m_totalpoint->editTotalpoint($datatotal, $bln, $thn);
                    }else{
                        $datatotal = array(
                            'id_ptk' => $id_ptk,
                            'jml_point' => $point,
                            'bln' => $bln,
                            'thn' => $thn
                        );
                        $success1 = $m_totalpoint->saveTotalpoint($datatotal);
                    }
                    $success = $m_point->savePoint($data);
                }
            }
        }
 
        $data = array(
            'getAbsensi' => $model->getAbsensihari($tgl),
            'getTotalpoint' => $m_totalpoint->getTotalpoint($bln, $thn)
        );
        echo view('index/sidebar_front');
        
        echo view('index/navbar_front');
        echo view('home/home_front', $data);
        echo view('index/footer_front');
    }
 
}
