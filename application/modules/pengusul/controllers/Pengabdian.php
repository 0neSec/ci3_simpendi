<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pengabdian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('log_in') == null) {
            redirect('Login', 'refresh');
        }
        $this->login     = $this->session->userdata('log_in')['is_logged_in'];
        $this->id        = $this->session->userdata('log_in')['id'];
        $this->name        = $this->session->userdata('log_in')['name'];
        $this->role        = $this->session->userdata('log_in')['role'];
        $this->prodi    = $this->session->userdata('log_in')['prodi'];
        $this->username    = $this->session->userdata('log_in')['username'];
        $this->kontak    = $this->session->userdata('log_in')['kontak'];
        $this->nidn        = $this->session->userdata('log_in')['nidn'];
        $this->nipy        = $this->session->userdata('log_in')['nipy'];
        if (empty($this->login) && ($this->role != 'pengusul')) {
            redirect('Login', 'refresh');
        }
        $this->logout  = base_url('Login/logout');
        $this->u3        = $this->uri->segment(3);
        $this->u4        = $this->uri->segment(4);
        $this->u5        = $this->uri->segment(5);
        $this->u6        = $this->uri->segment(6);
        $this->load->model('M_Universal');
        $this->load->model('M_tahun');
        $this->load->model('M_user');
        $this->load->model('M_hibah');
        $this->load->model('M_anggota');
        $this->load->model('M_luaran');
        $this->load->model('M_mahasiswa');
        $this->load->model('M_kontrol');
        $this->load->model('M_pejabat');
        $this->load->model('M_jurnal');
        $this->semester = $this->M_kontrol->all()->semester_aktif;
        $data = $this->M_Universal->getOne(array("id" => $this->id), "users");
        if (file_exists('upload/profil/' . $data->foto)) {
            $this->foto = base_url('upload/profil/' . $data->foto);
        } else {
            $this->foto = base_url('assets/adminto/assets/images/users/avatar-1.jpg');
        }
        $this->load->helper(array('file', 'resize', 'download'));
        $this->load->library(array('form_validation', 'm_pdf'));
    }
    public function index()
    {
        ini_set('date.timezone', 'Asia/Jakarta');
        $today  = date('Y-m-d H:i:s');
        $awal   = $this->M_kontrol->all()->awal;
        $akhir  = $this->M_kontrol->all()->akhir;
        $id     = $this->input->get('id', true);
        $kat    = 'pengabdian';

         if ($this->input->get('reset_acc') == 'true' && !empty($id)) {
            $this->M_hibah->update([
                'acc_kaprodi' => 'pending',
                'status_p'    => '1'
            ], $id);
            $log = [
                'hibah_id' => $id,
                'status'   => 1,
                'jenis'    => 'proposal',
                'nama'     => 'proposal siap diajukan ulang ke kaprodi'
            ];
            $this->M_hibah->insert_log($log);
        }
        if (($today <= $akhir) && ($today >= $awal)) {
            $data['penerimaan_usulan'] =    'on';
            $this->M_kontrol->update($data, '1');
        } else {
            $data['penerimaan_usulan'] =    'off';
            $this->M_kontrol->update($data, '1');
        }
        
        if (empty($this->M_hibah->cek_input($this->id, $kat, $awal, $akhir))){
            if ($this->M_kontrol->all()->penerimaan_usulan == 'off'){
                $part = 'show';
            } else {
                $part = 'input';
            }
            
        } else {
            if($id != ''){
                $part = 'edit';
            }else{
                $part = 'show';
            }
        }
        // ($this->M_kontrol->all()->penerimaan_usulan == 'off') ? $part = 'show' : '';
        $proposal = $this->M_hibah->getHibah($this->semester, $kat, $this->id);
        // $usulan = $this->M_hibah->usulanBaru('pengabdian');
        $anggota = $this->M_user->anggotas($this->id);
        $params = array(
            'title'       => 'Proposal',
            'anggotas'    => $anggota,
            'hibahs'      => $proposal,
            'page'        => 'pengabdian/ub',
            'part'        => $part,
            'idh'         => $id
        );
        $this->template($params);
    }
    public function submit()
    {
        $id = $this->input->get('id', true);
        $data = [
            'status_p' => '1'
        ];
        if ($this->M_hibah->update($data, $id)) {
            $log = [
                'hibah_id' => $id,
                'status'  => 1,
                'jenis'  => 'proposal',
                'nama'  => 'Menunggu Acc Kaprodi'
            ];
            $this->M_hibah->insert_log($log);
            $this->notifikasi->suksesEdit();
            redirect('pengusul/Pengabdian', 'refresh');
        } else {
            $this->notifikasi->gagalEdit();
            redirect('pengusul/Pengabdian', 'refresh');
        }
    }

    public function hapus()
    {
        $id = $this->input->get('id', true);
        $proposal = $this->M_hibah->getOne($id)->proposal;
        $delete = $this->M_hibah->delete($id);
        if ($delete) {
            if ($this->M_anggota->delete($id)) {
            @unlink('./upload/pengabdian/proposal/' . $proposal);
            $this->M_luaran->delete($id);
            $this->M_hibah->delete_log($id);
            $this->notifikasi->suksesHapus();
            redirect('pengusul/Pengabdian', 'refresh');
            }
        } else {
            $this->notifikasi->gagalHapus();
            redirect('pengusul/Pengabdian', 'refresh');
        }
    }

    public function update()
    {
        $config_rules = array(
            array(
                'field' => 'anggotas[]',
                'label' => 'Anggota',
                'rules' => 'required'
            ),
            array(
                'field' => 'mahasiswa1',
                'label' => 'Mahasiswa 1',
                'rules' => '',
            ),
            array(
                'field' => 'mahasiswa2',
                'label' => 'Mahasiswa 2',
                'rules' => '',
            ),
            array(
                'field' => 'keilmuan',
                'label' => 'Keilmuan',
                'rules' => 'required'

            ),
            array(
                'field' => 'jenis_pengabdian',
                'label' => 'Jenis Pengabdian',
                'rules' => 'required'
            ),

            array(
                'field' => 'luaran',
                'label' => 'Luaran',
                'rules' => 'required'

            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['proposal']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/proposal/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 5000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'proposal_' . $this->nidn . '_pengabdian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('proposal')) {
                    $proposal             = $this->upload->data();
                    $data['proposal']    = $proposal['file_name'];
                    $id                 =   $this->input->post('id', true);
                    $data['judul']        =    $this->input->post('judul', true);
                    $data['keilmuan']    =    $this->input->post('keilmuan', true);
                    $data['nominal']    =    $this->input->post('nominal', true);
                    $data['lokasi']     =    $this->input->post('lokasi', true);
                    $data['waktu']      =    $this->input->post('waktu', true);
                    $data['luaran']        =    $this->input->post('luaran', true);
                    $data['mahasiswa1']    =    $this->input->post('mahasiswa1', true);
                    $data['mahasiswa2']    =    $this->input->post('mahasiswa2', true);
                    
                    $fileSblumnya = $this->M_hibah->getOne($id)->proposal;
                    @unlink('./upload/pengabdian/proposal/' . $fileSblumnya);

                    if ($this->M_hibah->update($data, $id)) {
                        $this->M_luaran->delete($id);
                        $this->M_anggota->delete($id);
                        $luaran = explode(",",$this->input->post('luaran', true));
                        foreach ($luaran as $l) {
                            $item_luaran[] = [
                                'hibah_id' => $id,
                                'luaran'  => $l,
                                'tahun'  => $this->semester,
                                'kategori'  => 'penelitian'
                            ];
                        }
                        $this->M_luaran->insert($item_luaran);
                        $anggotas = $this->input->post('anggotas', true);
                        foreach ($anggotas as $anggota) {
                            $item[] = [
                                'hibah_id' => $id,
                                'user_id'  => $anggota,
                                'tahun'  => $this->semester,
                                'kategori'  => 'pengabdian'
                            ];
                        }
                        if ($this->M_anggota->insert($item)) {
                            $this->notifikasi->suksesEdit('dengan anggota');
                            redirect('pengusul/Pengabdian', 'refresh');
                        }
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Pengabdian', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');
                    redirect('pengusul/Pengabdian', 'refresh');
                }
            } else {
                $id                 =   $this->input->post('id', true);
                $data['judul']      =    $this->input->post('judul', true);
                $data['keilmuan']   =    $this->input->post('keilmuan', true);
                $data['nominal']    =    $this->input->post('nominal', true);
                $data['lokasi']     =    $this->input->post('lokasi', true);
                $data['waktu']      =    $this->input->post('waktu', true);
                $data['luaran']     =    $this->input->post('luaran', true);
                $data['mahasiswa1'] =    $this->input->post('mahasiswa1', true);
                $data['mahasiswa2'] =    $this->input->post('mahasiswa2', true);
                if ($this->M_hibah->update($data, $id)) {
                    $this->M_luaran->delete($id);
                    $this->M_anggota->delete($id);
                    $luaran = explode(",",$this->input->post('luaran', true));
                    foreach ($luaran as $l) {
                        $item_luaran[] = [
                            'hibah_id' => $id,
                            'luaran'  => $l,
                            'tahun'  => $this->semester,
                            'kategori'  => 'penelitian'
                        ];
                    }
                    $this->M_luaran->insert($item_luaran);
                    $anggotas = $this->input->post('anggotas', true);
                    foreach ($anggotas as $anggota) {
                        $item[] = [
                            'hibah_id' => $id,
                            'user_id'  => $anggota,
                            'tahun'  => $this->semester,
                            'kategori'  => 'pengabdian'
                        ];
                    }
                    if ($this->M_anggota->insert($item)) {
                        $this->notifikasi->suksesEdit('dengan anggota, tanpa upload proposal');
                        redirect('pengusul/Pengabdian', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalEdit();
                    redirect('pengusul/Pengabdian', 'refresh');
                }
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('pengusul/Pengabdian', 'refresh');
        }
    }
    
    public function store()
    {

        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => ''
            ),
            array(
                'field' => 'mahasiswa1',
                'label' => 'Mahasiswa 1',
                'rules' => '',
            ),
            array(
                'field' => 'mahasiswa2',
                'label' => 'Mahasiswa 2',
                'rules' => '',
            ),
            array(
                'field' => 'anggotas[]',
                'label' => 'Anggota',
                'rules' => 'required'
            ),
            array(
                'field' => 'keilmuan',
                'label' => 'Keilmuan',
                'rules' => 'required'

            ),
            array(
                'field' => 'nominal',
                'label' => 'Nominal',
                'rules' => 'required|numeric'

            ),
            array(
                'field' => 'jenis_pengabdian',
                'label' => 'jenis pengabdian',
                'rules' => 'required'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'luarans[]',
                'label' => 'Luaran',
                'rules' => 'required'
            ),
            array(
                'field' => 'lokasi',
                'label' => 'Lokasi',
                'rules' => 'required'
            ),
            array(
                'field' => 'waktu',
                'label' => 'Waktu',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        $luaran_tambahan = '';
        if(''==$this->input->post('luaran', true)){
            $luaran_tambahan = '';
        }else{
            $luaran_tambahan = ','.$this->input->post('luaran', true);
        }
        if ($this->form_validation->run() == true) {
            if ($_FILES['proposal']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/proposal/';
                $config['allowed_types']    = 'doc|docx|rtf';
                $config['max_size']            = 5000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'proposal_' . $this->nidn . '_pengabdian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('proposal')) {
                    $proposal               =   $this->upload->data();
                    $data['proposal']       =   $proposal['file_name'];
                    $data['user_id']        =    $this->id;
                    $data['prodi']          =    $this->prodi;
                    $data['kategori']       =    'pengabdian';
                    $data['judul']          =    $this->input->post('judul', true);
                    $data['tahun']          =    $this->semester;
                    $data['nominal']        =    $this->input->post('nominal', true);
                    $data['jenis_pengabdian'] = $this->input->post('jenis_pengabdian', true);
                    $data['keilmuan']       =    $this->input->post('keilmuan', true);
                    $data['luaran']         =    implode(",",$this->input->post('luarans', true)).$luaran_tambahan;
                    $data['luaran_wajib']=   $this->input->post('nama_jurnal', true).'-'.$this->input->post('akre', true);
                    $data['lokasi']         =    $this->input->post('lokasi', true);
                    $data['waktu']          =    $this->input->post('waktu', true);
                    $data['mahasiswa1']     =    $this->input->post('mahasiswa1', true);
                    $data['mahasiswa2']     =    $this->input->post('mahasiswa2', true);
                    $data['status_p']       =    0;

                    if ($this->M_hibah->insert($data)) {
                        $hibah_id = $this->db->insert_id();
                        // $luaran = explode(",",$this->input->post('luaran', true));
                        // foreach ($luaran as $l) {
                        //     $item_luaran[] = [
                        //         'hibah_id' => $hibah_id,
                        //         'luaran'  => $l,
                        //         'tahun'  => $this->semester,
                        //         'kategori'  => 'pengabdian'
                        //     ];
                        // }
                        $luaran = explode(",",$this->input->post('luaran', true));
                        $luarans = $this->input->post('luarans', true);
                        if(''==$this->input->post('luaran', true)){
                            foreach ($luarans as $lw) {
                                $item_luarans[] = [
                                    'hibah_id' => $hibah_id,
                                    'luaran'  => $lw,
                                    'tahun'  => $this->semester,
                                    'kategori'  => 'pengabdian'
                                ];
                            }
                            $this->M_luaran->insert($item_luarans);
                        }else{
                            foreach ($luaran as $lt) {
                                $item_luaran[] = [
                                    'hibah_id' => $hibah_id,
                                    'luaran'  => $lt,
                                    'tahun'  => $this->semester,
                                    'kategori'  => 'pengabdian'
                                ];
                            }
                            foreach ($luarans as $lw) {
                                $item_luarans[] = [
                                    'hibah_id' => $hibah_id,
                                    'luaran'  => $lw,
                                    'tahun'  => $this->semester,
                                    'kategori'  => 'pengabdian'
                                ];
                            }
                            $this->M_luaran->insert($item_luarans);
                            $this->M_luaran->insert($item_luaran);
                        }

                        $anggotas = $this->input->post('anggotas', true);
                        foreach ($anggotas as $anggota) {
                            $item[] = [
                                'hibah_id' => $hibah_id,
                                'user_id'  => $anggota
                            ];
                        }
                        if ($this->M_anggota->insert($item)) {
                            $log = [
                                'hibah_id' => $hibah_id,
                                'status'  => 0,
                                'jenis'  => 'proposal',
                                'nama'  => $this->name
                            ];
                            $this->M_hibah->insert_log($log);
                            $this->notifikasi->suksesAdd('dengan anggota');
                            redirect('pengusul/Pengabdian', 'refresh');
                        }
                        $this->notifikasi->suksesAdd('tanpa anggota');

                        redirect('pengusul/Pengabdian', 'refresh');
                    } else {
                        $this->notifikasi->gagalAdd();

                        redirect('pengusul/Pengabdian', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');

                    redirect('pengusul/Pengabdian', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('proposal kosong');

                redirect('pengusul/Pengabdian', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('pengusul/Pengabdian', 'refresh');
        }
    }

    public function pu()
    {
        $anggota = $this->M_user->anggotas($this->id);
        $reviewer = $this->M_user->reviewers();
        $hibah = $this->M_hibah->revisi2();
        if ($hibah != '') {
            if ($hibah->status_p == 2 || $hibah->status_p == 4) {
                $this->notifikasi->comment($hibah->comment);
            } else if ($hibah->status_p == 5) {
                $this->notifikasi->instruksi("Silahkan Cetak dan Jilid Proposal untuk dikumpulkan di P3M");
            }
        }
        $params = array(
            'title'        => 'Perbaikan Usulan',
            'hibah'    => $hibah,
            'reviewers' => $reviewer,
            'anggotas'  => $anggota,
            'page'        => 'pengabdian/pu'
        );
        $this->template($params);
    }

    public function lp()
    {
        $kat    = 'pengabdian';
        $anggota = $this->M_user->anggotas($this->id);
        $reviewer = $this->M_user->reviewers();
        $laporan = $this->M_hibah->getLaporan($this->semester, $kat, $this->id);
        $params = array(
            'title'     => 'Laporan pendahuluan',
            'hibahs'    => $laporan,
            'reviewers' => $reviewer,
            'anggotas'  => $anggota,
            'page'      => 'pengabdian/lp'
        );
        $this->template($params);
    }

    public function perbaikan()
    {
        $config_rules = array(
            array(
                'field' => 'mahasiswa1',
                'label' => 'Mahasiswa 1',
                'rules' => '',
            ),
            array(
                'field' => 'mahasiswa2',
                'label' => 'Mahasiswa 2',
                'rules' => '',
            ),
            array(
                'field' => 'keilmuan',
                'label' => 'Keilmuan',
                'rules' => 'required'
            ),
            array(
                'field' => 'luaran',
                'label' => 'Luaran',
                'rules' => 'required'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['proposal']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/proposal/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 5000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'proposal_' . $this->nidn . '_pengabdian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('proposal')) {
                    $proposal            =  $this->upload->data();
                    $data['proposal']    =  $proposal['file_name'];
                    $id                  =    $this->input->post('id', true);
                    $data['judul']       =    $this->input->post('judul', true);
                    $data['keilmuan']    =    $this->input->post('keilmuan', true);
                    $data['lokasi']      =    $this->input->post('lokasi', true);
                    $data['waktu']       =    $this->input->post('waktu', true);
                    $data['luaran']      =    $this->input->post('luaran', true);
                    $data['mahasiswa1']  =    $this->input->post('mahasiswa1', true);
                    $data['mahasiswa2']  =    $this->input->post('mahasiswa2', true);
                    $data['status_p']    =    3;

                    $fileSblumnya = $this->M_hibah->revisi2();
                    @unlink('./upload/pengabdian/proposal/' . $fileSblumnya->proposal);

                    if ($this->M_hibah->update($data, $id)) {
                        $log = [
                            'hibah_id' => $id,
                            'status'  => 3,
                            'jenis'  => 'proposal',
                            'nama'  => $this->name
                        ];
                        $this->M_hibah->insert_log($log);
                        $this->notifikasi->suksesEdit();
                        redirect('pengusul/Pengabdian', 'refresh');
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Pengabdian', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');
                    redirect('pengusul/Pengabdian', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('proposal kosong');

                $this->pu();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->pu();
        }
    }

    public function laporan()
    {
        $config_rules = array(
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/laporan/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 50000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'laporan_' . $this->nidn . '_pengabdian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan             = $this->upload->data();
                    $data['laporan']    = $laporan['file_name'];
                    $id                 =   $this->input->post('id', true);
                    $data['status_l']    =    1;

                    if ($this->M_hibah->update($data, $id)) {
                        $log = [
                            'hibah_id' => $id,
                            'status'  => 1,
                            'jenis'  => 'laporan',
                            'nama'  => $this->name
                        ];
                        $this->M_hibah->insert_log($log);
                        $this->notifikasi->suksesEdit('laporan berhasil upload');
                        redirect('pengusul/Pengabdian/lp', 'refresh');
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Pengabdian/lp', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('laporan gagal upload');
                    redirect('pengusul/Pengabdian/lp', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('laporan kosong');
                redirect('pengusul/Pengabdian/lp', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('pengusul/Pengabdian/lp', 'refresh');
        }
    }

    public function pl()
    {
        $anggota = $this->M_user->anggotas($this->id);
        $reviewer = $this->M_user->reviewers();
        $hibah = $this->M_hibah->revisi_laporan2();
        if ($hibah != '') {
            if ($hibah->status_l == 2) {
                $this->notifikasi->comment($hibah->comment);
            } else if ($hibah->status_l == 5) {
                $this->notifikasi->instruksi("Silahkan Cetak dan Jilid Laporan untuk dikumpulkan di P3M");
            }
        }
        $params = array(
            'title'        => 'Perbaikan Laporan',
            'hibah'    => $hibah,
            'reviewers' => $reviewer,
            'anggotas'  => $anggota,
            'page'        => 'pengabdian/pl'
        );
        $this->template($params);
    }

    public function rev_laporan()
    {
        $config_rules = array(
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/laporan/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 50000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'laporan_' . $this->nidn . '_pengabdian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan             = $this->upload->data();
                    $data['laporan']    = $laporan['file_name'];
                    $id                 =   $this->input->post('id', true);
                    $data['status_l']    =    3;

                    $fileSblumnya = $this->M_hibah->revisi_laporan2();
                    @unlink('./upload/pengabdian/laporan/' . $fileSblumnya->laporan);

                    if ($this->M_hibah->update($data, $id)) {
                        $log = [
                            'hibah_id' => $id,
                            'status'  => 3,
                            'jenis'  => 'laporan',
                            'nama'  => $this->name
                        ];
                        $this->M_hibah->insert_log($log);
                        $this->notifikasi->suksesEdit('laporan berhasil upload');
                        redirect('pengusul/Pengabdian/lp', 'refresh');
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Pengabdian/lp', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('laporan gagal upload');
                    redirect('pengusul/Pengabdian/lp', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('laporan kosong');
                redirect('pengusul/Pengabdian/lp', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('pengusul/Pengabdian/lp', 'refresh');
        }
    }

    public function luaran_wajib()
    {
        $jurnal_id = $this->input->post('jurnal_id', true);      
        $data=[]; $exc = '';
        if ($jurnal_id == ''){  
            $data['hibah_id']	= $this->input->post('hibah_id', true);
            $data['user_id']	= $this->input->post('user_id', true);
            $data['nama']	    = $this->input->post('nama_jurnal', true).';'.$this->input->post('akre', true);
            $data['status']     = $this->input->post('status', true);
        }
            if ($_FILES['file_jurnal']['size'] > 0) {
                $config['upload_path']        = './upload/jurnal/';
                $config['allowed_types']    = 'docx|doc|rtf|pdf';
                $config['max_size']            = 10000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'jurnal_' . $this->nidn;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('file_jurnal')) {
                    $jurnal             = $this->upload->data();
                    $data['file']    = $jurnal['file_name'];
                }
            }
            if ($jurnal_id == ''){                
                $exc = $this->M_jurnal->insert($data);
            } else {
                $exc = $this->M_jurnal->update($data, $jurnal_id);
            }
            if ($exc) {

                $this->notifikasi->suksesEdit('luaran wajib berhasil upload');
                redirect('pengusul/Pengabdian/lp', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();
                redirect('pengusul/Pengabdian/lp', 'refresh');
            }
                
    }

    public function download()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/pengabdian/proposal/' . $nama_file)) {
            force_download('./upload/pengabdian/proposal/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function download2()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/pengabdian/laporan/' . $nama_file)) {
            force_download('./upload/pengabdian/laporan/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function download3()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/jurnal/' . $nama_file)) {
            force_download('./upload/jurnal/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function pengesahan()
    {
        $id = $this->input->get('id', true);
        $tahun = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibah = $this->M_hibah->getOne($id);
        $anggota = $this->M_anggota->anggota($hibah->id);
        $mahasiswa = $this->M_hibah->mahasiswa($hibah->id);
        $params = array(
            'title'        => 'Perbaikan Usulan',
            'hibah'    => $hibah,
            'reviewers' => $reviewer,
            'anggotas'  => $anggota,
            'mahasiswas'  => $mahasiswa,
            'tahuns'    => $tahun,
            'page'        => 'pengabdian/pu'
        );
        require_once APPPATH . '../application/third_party/vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->AddPage("P", "", "", "", "", "30", "30", "20", "20", "", "", "", "", "", "", "", "", "", "", "", "A4");
        $data = $this->load->view('pengabdian/lembarPengesahan', $params, TRUE);
        $mpdf->WriteHTML($data);
        $mpdf->Output();
    }

    public function pengesahan2()
    {
        $tahun = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibah = $this->M_hibah->revisi2();
        $anggota = $this->M_anggota->anggota($hibah->id);
        $mahasiswa = $this->M_hibah->mahasiswa($hibah->id);
        $params = array(
            'title'        => 'Perbaikan Usulan',
            'hibah'    => $hibah,
            'reviewers' => $reviewer,
            'anggotas'  => $anggota,
            'mahasiswas'  => $mahasiswa,
            'tahuns'    => $tahun,
            'page'        => 'pengabdian/pu'
        );
        require_once APPPATH . '../application/third_party/vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->AddPage("P", "", "", "", "", "30", "30", "20", "20", "", "", "", "", "", "", "", "", "", "", "", "A4");
        $data = $this->load->view('pengabdian/lembarPengesahan2', $params, TRUE);
        $mpdf->WriteHTML($data);
        $mpdf->Output();
    }

    public function template($params = array())
    {
        if (count((array)$params) > 0) {
            if ($this->role == 'pengusul') {
                $params['menu']    = 'menu/menu';
            } else {
                redirect('Login', 'refresh');
            }
            $this->load->view('template', $params);
        } else {
            redirect('Login', 'refresh');
        }
    }
}