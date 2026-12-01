<?php

namespace App\Controllers;
use App\Models\Pegawai_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Katgaji_model;
use App\Models\Gaji_model;
use App\Models\Mastergaji_model;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;

use CodeIgniter\Controller;

class Gaji extends Controller
{
    public function index()
    {
        if(session()->get('level') !=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_katgaji = new Katgaji_model;
        $m_mastergaji = new Mastergaji_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Gaji Pegawai',
            'nav' => 'Gaji'
        );
        if(empty($this->request->getVar('jenis'))){
            $data = array(
                'getPegawai' => $model->getPegawaiall(),
                'getJenis' => $m_jenis->getJenis(),
                'getKatgaji' => $m_katgaji->getKatgaji(),
                'getKatgajidebit' => $m_katgaji->getKatgajidebit(),
                'getKatgajikredit' => $m_katgaji->getKatgajikredit(),
                'getBulan' => date('m'),
                'getTahun' => date('Y'),
                'Jenis' => 'All'
            );
        }else{
            $jenis = $this->request->getVar('jenis');
            $bln = $this->request->getVar('bln');
            $thn = $this->request->getVar('thn') ?? date('Y');
            if($jenis=='All'){
                $data = array(
                    'getPegawai' => $model->getPegawaiall(),
                    'getJenis' => $m_jenis->getJenis(),
                    'getKatgaji' => $m_katgaji->getKatgaji(),
                    'getKatgajidebit' => $m_katgaji->getKatgajidebit(),
                    'getKatgajikredit' => $m_katgaji->getKatgajikredit(),
                    'getBulan' => $bln,
                    'getTahun' => $thn,
                    'Jenis' => $jenis
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegawaipil($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'getKatgaji' => $m_katgaji->getKatgaji(),
                    'getKatgajidebit' => $m_katgaji->getKatgajidebit(),
                    'getKatgajikredit' => $m_katgaji->getKatgajikredit(),
                    'getBulan' => $bln,
                    'getTahun' => date('Y'),
                    'Jenis' => $jenis
                );
            }
            
        }
   
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/gajidosen', $data);
        echo view('index/footer');
    } 
    public function global()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Gaji Pegawai',
            'nav' => 'Gaji/global'
        );
        if(empty($this->request->getVar('jenis'))){
            $data = array(
                'getPegawai' => $model->getPegawaiall(),
                'getJenis' => $m_jenis->getJenis(),
                'getBulan' => date('m'),
                'getTahun' => date('Y'),
                'Jenis' => 'All'
            );
        }else{
            $jenis = $this->request->getVar('jenis');
            $bln = $this->request->getVar('bln');
            if($jenis=='All'){
                $data = array(
                    'getPegawai' => $model->getPegawaiall(),
                    'getJenis' => $m_jenis->getJenis(),
                    'getBulan' => $bln,
                    'getTahun' => date('Y'),
                    'Jenis' => $jenis
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegawaipil($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'getBulan' => $bln,
                    'getTahun' => date('Y'),
                    'Jenis' => $jenis
                );
            }
            
        }

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/gajiall', $data);
        echo view('index/footer');
    }
    
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Gaji_model;
        echo view('func');
        $id = $this->request->getPost('id');
        $jenis = $this->request->getPost('jenis');
        $bln = $this->request->getPost('bln');
        $thn = $this->request->getPost('thn');
        $id_kat = $this->request->getPost('id_kat');
        $nominal = $this->request->getPost('nominal');
        $jml_masuk = $this->request->getPost('jml_masuk');
        $transport = mastergajitransport($id,$this->request->getPost('thn'));
        $tot_transport = $jml_masuk*$transport;
        $jml_data=count($nominal);

        for ($i = 0; $i < $jml_data; $i++){
            $nom = preg_replace('/\D/', '', $nominal[$i]);
            $data = [
                
                [
                    'id_ptk' => $id,
                    'id_kat_gaji' => $id_kat[$i],
                    'nominal' => $nom,
                    'bln' => $this->request->getPost('bln'),
                    'thn' =>$this->request->getPost('thn'),
                    'tgl_entri' => date('Y-m-d'),
                    'id_user' => session()->get('id_user')
                ],
                
            ];

        //insert data
        $success = $model->saveGaji($data);
        }

        $datatransport = array(
            'id_ptk' => $id,
            'id_kat_gaji' => 88,
            'nominal' => $tot_transport,
            'bln' => $this->request->getPost('bln'),
            'thn' =>$this->request->getPost('thn'),
            'tgl_entri' => date('Y-m-d'),
            'id_user' => session()->get('id_user')
        );
        //insert data transport
        $success1 = $model->saveGaji($datatransport);

        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }
        
    }
    public function update()
    {
        $model = new Gaji_model;
        $id = $this->request->getPost('id');
        $jenis = $this->request->getPost('jenis');
        $bln = $this->request->getPost('bln');
        $thn = $this->request->getPost('thn');
        $id_kat = $this->request->getPost('id_kat');
        $nominal = $this->request->getPost('nominal');
        $transport = $this->request->getPost('transport');
        $jml_data=count($id_kat);
        for ($i = 0; $i < $jml_data; $i++){
            $data = [
                
                [
                    'id_ptk' => $id,
                    'id_kat_gaji' => $id_kat[$i],
                    'nominal' => $nominal[$i],
                    'bln' => $bln,
                    'thn' =>$thn
                ],
                
            ];

        //update data
        $success = $model->editGaji($data);
        }

        $datatransport = array(
            'id_ptk' => $id,
            'id_kat_gaji' => 88,
            'nominal' => $transport,
            'bln' => $bln,
            'thn' =>$thn
        );
        //update data
        $success1 = $model->editGaji($datatransport);

        
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }
    }
   
    public function hapus()
    {
        $model = new Gaji_model;
        $id = $this->request->getPost('id');
        $bln = $this->request->getPost('bln');
        $thn = $this->request->getPost('thn');
        $jenis = $this->request->getPost('jenis');
        if (isset($id)) {
            //hapus data 
            $success = $model->hapusGaji($id,$bln,$thn);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }
    }
    public function copy()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Gaji_model;
        $jenis = $this->request->getPost('jenis');
        $bln = $this->request->getPost('bln');
        $thn = $this->request->getPost('thn');
        $bln_sebelum = $bln-1;

        //cek apakah ada gaji dibulan sebelumnya
        $db = \Config\Database::connect();
        $builder = $db->table('gaji');
        $builder->where('bln', $bln_sebelum);
        $builder->where('thn', $thn);
        $all =  $builder->countAllResults();

        if($all>0){
            //ambil semua data di gaji pada bulan sebelumnya
            
            $builder1 = $db->table('gaji');
            $builder1->select('id_ptk,id_kat_gaji,nominal');
            $builder1->where('bln', $bln_sebelum);
            $query = $builder1->get();
            foreach ($query->getResult() as $row) {
                $data = array(
                    'id_ptk' => $row->id_ptk,
                    'id_kat_gaji' => $row->id_kat_gaji,
                    'nominal' => $row->nominal,
                    'bln' => $bln,
                    'thn' => $thn,
                    'tgl_entri' => date('Y-m-d'),
                    'id_user' => session()->get('id_user')
                );
                //insert data
                $success = $model->saveGaji($data);
            }
        }else{
            session()->setFlashdata('error','Ditambahkan, Data gaji bulan sebelumnya terdeteksi kosong');
            return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }

        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }
        
    }
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_katgaji = new Katgaji_model;
        $bln = $this->request->getPost('bln');
        $id = $this->request->getPost('id_ptk');

        if(empty($this->request->getVar('id_ptk'))){
            $data = array(
                'getPegawai' =>$model->getPegawaifiltergaji(),
                'getKetgajidebit' => $m_katgaji->getKatgajidebit(),
                'getKetgajikredit' => $m_katgaji->getKatgajikredit(),
                'getBulan' =>$bln,
                'getId' =>0
            );
        
        }else{ 
            //ambil nama pegawai
            $db = \Config\Database::connect();
            $query = $db->query("SELECT nama_ptk,nama_jenis_ptk,nm_divisi,nip,tgl_join FROM t_ptk 
            join r_jenis_ptk ON r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk
            join r_divisi ON r_divisi.id_divisi = t_ptk.id_divisi
            where t_ptk.id_ptk='$id'");
            $row = $query->getRow();
            $nm = $row->nama_ptk;
 
            $data = array(
                'getPegawai' =>$model->getPegawaifiltergaji(),
                'getKetgajidebit' => $m_katgaji->getKatgajidebit(),
                'getKetgajikredit' => $m_katgaji->getKatgajikredit(),
                'getBulan' =>$bln,
                'getTahun' =>date('Y'),
                'getNama' =>$nm,
                'getDivisi' =>$row->nm_divisi,
                'getJenis' =>$row->nama_jenis_ptk,
                'getNip' =>$row->nip,
                'getJoin' =>$row->tgl_join,
                'getId' =>$id
            );
        }
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Laporan Gaji Per Pegawai',
            'nav' => 'Gaji/report'
        );
    
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/gajipegawai', $data);
        echo view('index/footer');
    }
    
    public function pegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_katgaji = new Katgaji_model;
        $bln = $this->request->getPost('bln');
        $id = session()->get('id_user');

        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Laporan Gaji Pegawai',
            'nav' => 'Gaji/pegawai'
        );

        if(empty($this->request->getVar('bln'))){
            $bln = date('m');
        }else{
            $bln = $this->request->getVar('bln');
        }
        
         //ambil nama pegawai
         $db = \Config\Database::connect();
         $query = $db->query("SELECT nama_ptk,nama_jenis_ptk,nm_divisi,nip,tgl_join FROM t_ptk 
         join r_jenis_ptk ON r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk
         join r_divisi ON r_divisi.id_divisi = t_ptk.id_divisi
         where t_ptk.id_ptk='$id'");
         $row = $query->getRow();
         $nm = $row->nama_ptk;

         $data = array(
             'getPegawai' =>$model->getPegawaifiltergaji(),
             'getKetgajidebit' => $m_katgaji->getKatgajidebit(),
             'getKetgajikredit' => $m_katgaji->getKatgajikredit(),
             'getBulan' =>$bln,
             'getTahun' =>date('Y'),
             'getNama' =>$nm,
             'getDivisi' =>$row->nm_divisi,
             'getJenis' =>$row->nama_jenis_ptk,
             'getNip' =>$row->nip,
             'getJoin' =>$row->tgl_join,
             'getId' =>$id
         );
 
        echo view('index/sidebar');
        echo view('func'); 
        echo view('index/navbar',  $datanav);
        echo view('report/gajiperpegawai', $data);
        echo view('index/footer');
    }
    
    public function slipMassal()
    {
        if (!session()->get('logged_in') || (string) session()->get('level') !== '1') {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }

        $pegawai = (new Pegawai_model)->getPegawaifiltergaji();
        $ids = array_column($pegawai, 'id_ptk');
        $id = $this->request->getGet('id');
        $db = \Config\Database::connect();
        $query = $db->table('t_ptk p')
            ->select('p.id_ptk, p.nama_ptk, p.nip, p.tgl_join, d.nm_divisi, j.nama_jenis_ptk')
            ->join('r_divisi d', 'd.id_divisi = p.id_divisi')
            ->join('r_jenis_ptk j', 'j.id_jenis_ptk = p.id_jenis_ptk')
            ->where('p.status_ptk', 1);
            
        if ($id === null) {
            $rows = $ids ? $query->whereIn('p.id_ptk', $ids)->orderBy('p.nama_ptk')->get()->getResultArray() : [];
            return view('report/slip_massal', ['rows' => $rows]);
        }
        $bulan = $this->request->getGet('bln');
        if (!is_string($bulan) || !preg_match('/^(?:0?[1-9]|1[0-2])$/D', $bulan)
            || !is_string($id) || !in_array($id, array_map('strval', $ids), true)) {
            return $this->response->setStatusCode(400)->setBody('Pilihan tidak valid.');
        }
        $p = $query->where('p.id_ptk', $id)->get()->getRow();
        if (!$p) {
            return $this->response->setStatusCode(404)->setBody('Pegawai tidak ditemukan.');
        }
        $kategori = new Katgaji_model;
        $html = view('func') . view('print/gajipegawai', [
            'getPegawai' => $pegawai,
            'getKetgajidebit' => $kategori->getKatgajidebit(),
            'getKetgajikredit' => $kategori->getKatgajikredit(),
            'getBulan' => (int) $bulan, 'getTahun' => date('Y'),
            'getNama' => $p->nama_ptk, 'getDivisi' => $p->nm_divisi,
            'getJenis' => $p->nama_jenis_ptk, 'getNip' => $p->nip,
            'getJoin' => $p->tgl_join, 'getId' => $id
        ]);
        $pdf = new \Dompdf\Dompdf();
        $pdf->setPaper('A4', 'portrait');
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();
        $name = preg_replace('/[^\pL\pN _-]+/u', '-', $p->nama_ptk);
        return $this->response->download(sprintf('Slip-%s-%s-%s-%02d.pdf', $name, $id, date('Y'), $bulan), $pdf->output())
            ->setContentType('application/pdf')->setHeader('Cache-Control', 'private, no-store');
    }
    
    public function cetakpegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_katgaji = new Katgaji_model;
        $bln = $this->request->getVar('bln');
        $thn = $this->request->getVar('thn');
        $id = $this->request->getVar('id');

        //ambil nama pegawai
        $db = \Config\Database::connect();
        $query = $db->query("SELECT nama_ptk,nama_jenis_ptk,nm_divisi,nip,tgl_join FROM t_ptk 
        join r_jenis_ptk ON r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk
        join r_divisi ON r_divisi.id_divisi = t_ptk.id_divisi
        where t_ptk.id_ptk='$id'");
        $row = $query->getRow();
        $nm = $row->nama_ptk;

        $data = array(
            'getPegawai' =>$model->getPegawaifiltergaji(),
            'getKetgajidebit' => $m_katgaji->getKatgajidebit(),
            'getKetgajikredit' => $m_katgaji->getKatgajikredit(),
            'getBulan' =>$bln,
            'getTahun' =>date('Y'),
            'getNama' =>$nm,
            'getDivisi' =>$row->nm_divisi,
            'getJenis' =>$row->nama_jenis_ptk,
            'getNip' =>$row->nip,
            'getJoin' =>$row->tgl_join,
            'getId' =>$id
        );

        echo view('func');
        echo view('print/gajipegawai', $data);
    }
    public function cetakgajiall()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $bln = $this->request->getVar('bln');
        $thn = $this->request->getVar('thn');

        $data = array(
            'getPegawai' => $model->getPegawaiall(),
            'getJenis' => $m_jenis->getJenis(),
            'getBulan' => $bln,
            'getTahun' => $thn
        );

        echo view('func');
        echo view('print/gajiall', $data);
    }
    public function approve()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Gaji_model;
        $id_ptk = $this->request->getPost('approve');
        $jenis = $this->request->getPost('jenis');
        $bln = $this->request->getPost('bln');
        $thn = $this->request->getPost('thn');
        $jml_data=count($id_ptk);

        for ($i = 0; $i < $jml_data; $i++){
            $data = [
                
                [
                    'id_ptk' => $id_ptk[$i],
                    'bln' => $this->request->getPost('bln'),
                    'thn' => $this->request->getPost('thn'),
                    'tgl_approve' => date('Y-m-d'),
                    'id_user' => session()->get('id_user')
                ],
                
            ];

        //insert data
        $success = $model->saveGajiapprove($data);
        }

        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Gaji?jenis='.$jenis.'&bln='.$bln.'&thn='.$thn);
        }
        
    }
    public function history()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Gaji Pegawai',
            'nav' => 'Gaji/global'
        );
        if(empty($this->request->getVar('thn'))){
            $thn = date('Y');
            $data = array(
                'getPegawai' => $model->getPegawaiall(),
                'getJenis' => $m_jenis->getJenis(),
                'getTahun' => $thn,
                'Jenis' => 'All'
            );
        }else{
            $thn = $this->request->getVar('thn');
            $data = array(
                'getPegawai' => $model->getPegawaiall(),
                'getTahun' => $thn
            );
            
        }

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/historygaji', $data);
        echo view('index/footer');
    }
    
    // function bulk insert/import excel untuk entry gaji
    public function importExcel()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
    
        $bln   = $this->request->getPost('bln');
        $thn   = $this->request->getPost('thn');
        $jenis = $this->request->getPost('jenis');
        $back  = '/Gaji?jenis=' . $jenis . '&bln=' . $bln . '&thn=' . $thn;
    
        $file_excel = $this->request->getFile('file_excel');
        if (!$file_excel || !$file_excel->isValid()) {
            return redirect()->to($back)->with('error', 'Gagal upload file Excel.');
        }
    
        // Baca file
        try {
            $reader = ($file_excel->getClientExtension() == 'xls')
                ? new \PhpOffice\PhpSpreadsheet\Reader\Xls()
                : new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $dataExcel = $reader->load($file_excel->getTempName())->getActiveSheet()->toArray();
        } catch (\Throwable $e) {
            return redirect()->to($back)->with('error', 'File Excel tidak bisa dibaca. Pastikan formatnya benar.');
        }
    
        $db      = \Config\Database::connect();
        $bln_int = (int) $bln;
    
        // =====================================================
        // TAHAP 1: VALIDASI (belum ada yang disimpan)
        // =====================================================
        $errors = [];
        $seen   = [];   // nip => nomor baris pertama kemunculan
        $rows   = [];   // baris yang lolos cek awal
    
        foreach ($dataExcel as $key => $row) {
            if ($key == 0) continue;
            $baris = $key + 1; // nomor baris sesuai tampilan Excel
    
            $nip = trim((string) ($row[0] ?? ''));
            if ($nip === '') continue; // baris kosong, abaikan
    
            // 1. NIP dobel di file
            if (isset($seen[$nip])) {
                $errors[] = "Baris $baris: NIP $nip dobel (sudah ada di baris {$seen[$nip]}).";
                continue;
            }
            $seen[$nip] = $baris;
    
            // 2. Kolom wajib kosong (sesuaikan daftar kolom wajibnya)
            $wajib = [1 => 'Gaji Pokok (B)'];
            foreach ($wajib as $idx => $namaKolom) {
                if (trim((string) ($row[$idx] ?? '')) === '') {
                    $errors[] = "Baris $baris: kolom $namaKolom kosong (NIP $nip).";
                }
            }
    
            $rows[$nip] = ['baris' => $baris, 'row' => $row];
        }
    
        // 3. NIP tidak terdaftar di t_ptk (1 query saja)
        $mapNip = [];
        if (!empty($rows)) {
            $pegawai = $db->table('t_ptk')->select('id_ptk, nip')
                          ->whereIn('nip', array_map('strval', array_keys($rows)))
                          ->get()->getResultArray();
            $mapNip = array_column($pegawai, 'id_ptk', 'nip');
        }
        foreach ($rows as $nip => $item) {
            if (!isset($mapNip[$nip])) {
                $errors[] = "Baris {$item['baris']}: NIP $nip tidak terdaftar di data pegawai.";
            }
        }
    
        // Kalau ada masalah, stop. Tidak ada data yang tersimpan.
        if (!empty($errors)) {
            return redirect()->to($back)
                ->with('error', 'Import dibatalkan, ada ' . count($errors) . ' masalah di file Excel:')
                ->with('error_list', $errors);
        }
    
        // =====================================================
        // TAHAP 2: SIMPAN (dalam transaction)
        // =====================================================
        $modelGaji     = new Gaji_model();
        $batchDataGaji = [];
    
        $db->transBegin();
        try {
            $angka = function ($v) {
                $bersih = preg_replace('/\D/', '', explode(',', (string) ($v ?? 0))[0]);
                return $bersih === '' ? 0 : (int) $bersih;
            };
            foreach ($rows as $nip => $item) {
                $row    = $item['row'];
                $id_ptk = $mapNip[$nip];
        
                $dataMaster = [
                    'id_ptk'     => $id_ptk,
                    'tahun'      => $thn,
                    'gaji_pokok' => $angka($row[1]),
                    'jabatan'    => $angka($row[2]),
                    'kinerja'    => $angka($row[3]),
                    'transport'  => $angka($row[4]),
                    'komunikasi' => $angka($row[5]),
                ];
    
                $where = ['id_ptk' => $id_ptk, 'tahun' => $thn];
                if ($db->table('master_gaji')->where($where)->countAllResults() > 0) {
                    $db->table('master_gaji')->where($where)->update($dataMaster);
                } else {
                    $db->table('master_gaji')->insert($dataMaster);
                }
    
                $db->table('gaji')
                   ->where(['id_ptk' => $id_ptk, 'bln' => $bln_int, 'thn' => $thn])
                   ->whereIn('id_kat_gaji', [17, 18, 6, 7, 8])
                   ->delete();
    
                $komponen = [17 => $row[6], 18 => $row[7], 6 => $row[8], 7 => $row[9], 8 => $row[10]];
                foreach ($komponen as $id_kat => $nominal) {
                    $nom = $angka($nominal);
                    if ($nom > 0) {
                        $batchDataGaji[] = [
                            'id_ptk'      => $id_ptk,
                            'id_kat_gaji' => $id_kat,
                            'nominal'     => $nom,
                            'bln'         => $bln_int,
                            'thn'         => $thn,
                            'tgl_entri'   => date('Y-m-d'),
                            'id_user'     => session()->get('id_user'),
                        ];
                    }
                }
            }
    
            if (!empty($batchDataGaji)) {
                $modelGaji->saveGaji($batchDataGaji);
            }
    
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Import gaji gagal: ' . $e->getMessage());
    
            return redirect()->to($back)
                ->with('error', 'Import gagal karena kesalahan database. Tidak ada data yang diubah. Hubungi admin jika berulang.');
        }
    
        return redirect()->to($back)->with('success', count($rows) . ' pegawai berhasil diimport (Master & Bulanan).');
    }
}
