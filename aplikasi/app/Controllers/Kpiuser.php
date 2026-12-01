<?php

namespace App\Controllers;
use App\Models\Kpikuantitatif_model;
use App\Models\Kpikualitatif_model;
use App\Models\Pegawai_model;
use App\Models\Hasilkuantitatif_model;
use CodeIgniter\Controller;

class Kpiuser extends Controller
{
    public function index()
    {
        if(session()->get('level')!=2) {
            return redirect()->to('Cpanel');
        }
        $model = new Hasilkuantitatif_model;
        $m_kpi = new Kpikuantitatif_model;
        $m_ptk = new \App\Models\Pegawai_model;
        $id_ptk = session()->get('id_user');
        // ambil id_divisi berdasarkan id_ptk
        $divisi = $m_ptk->getDivisiByPtk($id_ptk);
        $id_divisi = $divisi ? $divisi['id_divisi'] : null;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Hasil KPI Kuantitatif',
            'nav' => 'Kpiuser'
        );

        $bln = $this->request->getVar('bln') ?? date('m');
        $thn = $this->request->getVar('thn') ?? date('Y');
        

        $data = array(
            'getKpi' => $m_kpi->getKpidivisi($id_divisi),
            'idBulan' => $bln,
            'idTahun' => $thn
        );

         
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/kpiuser', $data);
        echo view('index/footer');
    }
    
    public function add()
    {
        
        $model = new Hasilkuantitatif_model;

        $id_kpi = $this->request->getPost('id_kpi');
        $nilai = $this->request->getPost('nilai');
        $bln = $this->request->getPost('bln');
        $id_ptk = session()->get('id_user');
        $jml_data=count($id_kpi);

        for ($i = 0; $i < $jml_data; $i++){
            $data = [
                
                [
                    'id_kpi' => $id_kpi[$i],
                    'isian' => $nilai[$i],
                    'bln' => $bln,
                    'thn' => date('Y'),
                    'id_ptk' => $id_ptk,
                    'tgl_entri' => date('Y-m-d')
                ],
                
            ];

        //insert data
        $success = $model->saveKpihasilall($data);
        }

        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Kpiuser/?bln='.$bln);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Kpiuser/?bln='.$bln);
        }
        
    }
    public function update()
    {  
        $model = new Hasilkuantitatif_model;

        $id_kpi = $this->request->getPost('id_kpi');
        $nilai = $this->request->getPost('nilai');
        $bln = $this->request->getPost('bln');
        $id_ptk = session()->get('id_user');
        $jml_data=count($id_kpi);
        echo view('func');
        for ($i = 0; $i < $jml_data; $i++){
            $id = $id_kpi[$i];
            //cek apakah data sudah ada
            $nilaientri = nilaihasilkpikuantitatif(session()->get('id_user'),$bln,$id);

            if($nilaientri==""){
                $data = [
                
                    [
                        'id_kpi' => $id_kpi[$i],
                        'isian' => $nilai[$i],
                        'bln' => $bln,
                        'thn' => date('Y'),
                        'id_ptk' => $id_ptk,
                        'tgl_entri' => date('Y-m-d')
                    ],
                    
                ];
                 //insert data
                $success = $model->saveKpihasilall($data);
            }else{
                $data = [
                
                    [
                        'id_kpi' => $id_kpi[$i],
                        'isian' => $nilai[$i],
                        'bln' => $bln,
                        'thn' => date('Y'),
                        'id_ptk' => $id_ptk,
                        'tgl_entri' => date('Y-m-d')
                    ],
                    
                ];
                 //update data
                $success1 = $model->editKpihasilall($data);
            }

            
        }

        session()->setFlashdata('success','Ditambahkan');
        return redirect()->to('/Kpiuser/?bln='.$bln);
        
    }
}
