<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Mandiri extends CI_Controller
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
        $this->load->model('M_mandiri');
        $this->load->model('M_anggota');
        $this->load->model('M_luaran');
        $this->load->model('M_kontrol');
        $this->load->model('M_pejabat');
        $this->load->model('M_mahasiswa');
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
        
        $id     = $this->input->get('id', true);
        $part = $this->input->get('part', true);
        $kat    = 'penelitian';
        $laporan = $this->M_mandiri->get_laporan($this->id, $kat);
        $mandiris = $this->M_mandiri->PenelitianM();
        $params = array(
            'title'       => 'Penelitian Mandiri',
            'laporan'     => $laporan,
            'mandiris'    => $mandiris,
            'page'        => 'mandiri/penelitian',
            'part'        => $part,
            'idh'        => $id
        );
        $this->template($params);
    }

    public function penelitian()
    {
        $id     = $this->input->get('id', true);
        $part = $this->input->get('part', true);
        $kat    = 'penelitian';
        $laporan = $this->M_mandiri->get_laporan($this->id, $kat);
        $mandiris = $this->M_mandiri->PenelitianM();
        $params = array(
            'title'       => 'Penelitian Mandiri',
            'laporan'     => $laporan,
            'mandiris'    => $mandiris,
            'page'        => 'mandiri/penelitian',
            'part'        => $part,
            'idh'        => $id
        );
        $this->template($params);
    }

    public function pengabdian()
    {
        $id     = $this->input->get('id', true);
        $part = $this->input->get('part', true);
        $kat    = 'pengabdian';
        $laporan = $this->M_mandiri->get_laporan($this->id, $kat);
        $mandiris = $this->M_mandiri->PengabdianM();
        $params = array(
            'title'       => 'Pengabdian Mandiri',
            'laporan'     => $laporan,
            'mandiris'    => $mandiris,
            'page'        => 'mandiri/pengabdian',
            'part'        => $part,
            'idh'        => $id
        );
        $this->template($params);
    }

    public function submit()
    {
        $id = $this->input->get('id', true);
        $data = [
            'status' => '1'
        ];
        if ($this->M_mandiri->update($data, $id)) {
            
            $this->notifikasi->suksesEdit();
            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
        } else {
            $this->notifikasi->gagalEdit();
            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
        }
    }

    public function submit2()
    {
        $id = $this->input->get('id', true);
        $data = [
            'status' => '1'
        ];
        if ($this->M_mandiri->update($data, $id)) {
            
            $this->notifikasi->suksesEdit();
            redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
        } else {
            $this->notifikasi->gagalEdit();
            redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
        }
    }

    public function hapus()
    {
        $id = $this->input->get('id', true);
        $laporan = $this->M_mandiri->getOne($id)->laporan;
        $delete = $this->M_mandiri->delete($id);
        if ($delete) {
            @unlink('./upload/penelitian/' . $laporan);
            $this->M_luaran->delete($id);
            $this->notifikasi->suksesHapus();
            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
        } else {
            $this->notifikasi->gagalHapus();
            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
        }
    }

    public function update()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required'
            ),
            array(
                'field' => 'anggota',
                'label' => 'Anggota',
                'rules' => 'required'
            ),
            array(
                'field' => 'mahasiswa',
                'label' => 'Mahasiswa',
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
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/penelitian/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 30000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'laporan_' . $this->nidn . '_penelitian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan            = $this->upload->data();
                    $data['laporan']    = $laporan['file_name'];
                    $id                  =   $this->input->post('id', true);
                    $data['tahun']       =    $this->input->post('tahun', true);
                    $data['judul']       =    $this->input->post('judul', true);
                    $data['anggota']       =    $this->input->post('anggota', true);
                    $data['keilmuan']    =    $this->input->post('keilmuan', true);
                    $data['nominal']     =    $this->input->post('nominal', true);
                    $data['luaran']      =    $this->input->post('luaran', true);
                    $data['mahasiswa1']  =    $this->input->post('mahasiswa', true);
                    
                    $fileSblumnya = $this->M_mandiri->getOne($id)->laporan;
                    @unlink('./upload/penelitian/' . $fileSblumnya);

                    if ($this->M_mandiri->update($data, $id)) {
                        $this->M_luaran->delete($id);
                        $luaran = explode(",",$this->input->post('luaran', true));
                        foreach ($luaran as $l) {
                            $item_luaran[] = [
                                'hibah_id' => $id,
                                'luaran'  => $l,
                                'tahun'  => $this->semester,
                                'kategori'  => 'penelitian'
                            ];
                        }
                        
                        if ($this->M_luaran->insert($item_luaran)) {
                            $this->notifikasi->suksesEdit();
                            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                        }
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');
                    redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                }
            } else {
                $id                 =   $this->input->post('id', true);
                $data['tahun']      =    $this->input->post('tahun', true);
                $data['judul']      =    $this->input->post('judul', true);
                $data['anggota']       =    $this->input->post('anggota', true);
                $data['keilmuan']   =    $this->input->post('keilmuan', true);
                $data['nominal']    =    $this->input->post('nominal', true);
                $data['luaran']     =    $this->input->post('luaran', true);
                $data['mahasiswa1'] =    $this->input->post('mahasiswa', true);
                if ($this->M_mandiri->update($data, $id)) {
                    $this->M_luaran->delete($id);
                    $luaran = explode(",",$this->input->post('luaran', true));
                    foreach ($luaran as $l) {
                        $item_luaran[] = [
                            'hibah_id' => $id,
                            'luaran'  => $l,
                            'tahun'  => $this->semester,
                            'kategori'  => 'penelitian'
                        ];
                    }
                    
                    if ($this->M_luaran->insert($item_luaran)) {
                        $this->notifikasi->suksesEdit('tanpa upload proposal');
                            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalEdit();
                    redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                }
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
        }
    }

    public function update2()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required'
            ),
            array(
                'field' => 'anggota',
                'label' => 'Anggota',
                'rules' => 'required'
            ),
            array(
                'field' => 'mahasiswa',
                'label' => 'Mahasiswa',
                'rules' => '',
            ),
            array(
                'field' => 'keilmuan',
                'label' => 'Keilmuan',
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
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 30000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'laporan_' . $this->nidn . '_pengabdian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan            = $this->upload->data();
                    $data['laporan']    = $laporan['file_name'];
                    $id                  =   $this->input->post('id', true);
                    $data['tahun']       =    $this->input->post('tahun', true);
                    $data['judul']       =    $this->input->post('judul', true);
                    $data['anggota']     =    $this->input->post('anggota', true);
                    $data['keilmuan']    =    $this->input->post('keilmuan', true);
                    $data['nominal']     =    $this->input->post('nominal', true);
                    $data['lokasi']      =    $this->input->post('lokasi', true);
                    $data['waktu']       =    $this->input->post('waktu', true);
                    $data['luaran']      =    $this->input->post('luaran', true);
                    $data['mahasiswa1']  =    $this->input->post('mahasiswa', true);
                    
                    $fileSblumnya = $this->M_mandiri->getOne($id)->laporan;
                    @unlink('./upload/pengabdian/' . $fileSblumnya);

                    if ($this->M_mandiri->update($data, $id)) {
                        $this->M_luaran->delete($id);
                        $luaran = explode(",",$this->input->post('luaran', true));
                        foreach ($luaran as $l) {
                            $item_luaran[] = [
                                'hibah_id' => $id,
                                'luaran'  => $l,
                                'tahun'  => $this->semester,
                                'kategori'  => 'pengabdian'
                            ];
                        }
                        
                        if ($this->M_luaran->insert($item_luaran)) {
                            $this->notifikasi->suksesEdit();
                            redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                        }
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('laporan gagal upload');
                    redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                }
            } else {
                $id                 =   $this->input->post('id', true);
                $data['tahun']      =    $this->input->post('tahun', true);
                $data['judul']      =    $this->input->post('judul', true);
                $data['anggota']       =    $this->input->post('anggota', true);
                $data['keilmuan']   =    $this->input->post('keilmuan', true);
                $data['nominal']    =    $this->input->post('nominal', true);
                $data['lokasi']    =    $this->input->post('lokasi', true);
                $data['waktu']    =    $this->input->post('waktu', true);
                $data['luaran']     =    $this->input->post('luaran', true);
                $data['mahasiswa1'] =    $this->input->post('mahasiswa', true);
                if ($this->M_mandiri->update($data, $id)) {
                    $this->M_luaran->delete($id);
                    $luaran = explode(",",$this->input->post('luaran', true));
                    foreach ($luaran as $l) {
                        $item_luaran[] = [
                            'hibah_id' => $id,
                            'luaran'  => $l,
                            'tahun'  => $this->semester,
                            'kategori'  => 'pengabdian'
                        ];
                    }
                    
                    if ($this->M_luaran->insert($item_luaran)) {
                        $this->notifikasi->suksesEdit('tanpa upload laporan');
                            redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalEdit();
                    redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                }
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
        }
    }

    public function store()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required'
            ),
            array(
                'field' => 'anggota',
                'label' => 'Anggota',
                'rules' => 'required'
            ),
            array(
                'field' => 'mahasiswa',
                'label' => 'Mahasiswa',
                'rules' => '',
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
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'luaran',
                'label' => 'Luaran',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/penelitian/';
                $config['allowed_types']    = 'doc|docx|rtf';
                $config['max_size']            = 30000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'mandiri_' . $this->nidn . '_penelitian_' . $this->semester;
                // 
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan           = $this->upload->data();
                    $data['laporan']   = $laporan['file_name'];
                    $data['user_id']    =    $this->id;
                    $data['prodi']      =    $this->prodi;
                    $data['kategori']   =    'penelitian';
                    $data['judul']      =    $this->input->post('judul', true);
                    $data['tahun']      =    $this->input->post('tahun', true);
                    $data['nominal']    =    $this->input->post('nominal', true);
                    $data['keilmuan']   =    $this->input->post('keilmuan', true);
                    $data['anggota']     =    $this->input->post('anggota', true);
                    $data['luaran']     =    $this->input->post('luaran', true);
                    $data['mahasiswa1'] =    $this->input->post('mahasiswa', true);
                    $data['status']   =    0;

                    if ($this->M_mandiri->insert($data)) {
                        $hibah_id = $this->db->insert_id();
                        $luaran = explode(",",$this->input->post('luaran', true));
                        foreach ($luaran as $l) {
                            $item_luaran[] = [
                                'hibah_id' => $hibah_id,
                                'luaran'  => $l,
                                'tahun'  => $this->semester,
                                'kategori'  => 'penelitian'
                            ];
                        }
                        $this->M_luaran->insert($item_luaran);                       
                        
                        redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                    } else {
                        $this->notifikasi->gagalAdd();
                        redirect('pengusul/Mandiri/penelitian?part=input', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');

                    redirect('pengusul/Mandiri/penelitian?part=input', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('proposal kosong');

                redirect('pengusul/Mandiri/penelitian?part=input', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('pengusul/Mandiri/penelitian?part=input', 'refresh');
        }
    }

    public function store2()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required'
            ),
            array(
                'field' => 'anggota',
                'label' => 'Anggota',
                'rules' => 'required'
            ),
            array(
                'field' => 'mahasiswa',
                'label' => 'Mahasiswa',
                'rules' => '',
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
                'field' => 'lokasi',
                'label' => 'Lokasi',
                'rules' => 'required'
            ),
            array(
                'field' => 'waktu',
                'label' => 'Waktu',
                'rules' => 'required'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'luaran',
                'label' => 'Luaran',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/';
                $config['allowed_types']    = 'doc|docx|rtf';
                $config['max_size']            = 30000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'mandiri_' . $this->nidn . '_pengabdian_' . $this->semester;
                // 
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan           = $this->upload->data();
                    $data['laporan']   = $laporan['file_name'];
                    $data['user_id']    =    $this->id;
                    $data['prodi']      =    $this->prodi;
                    $data['kategori']   =    'pengabdian';
                    $data['judul']      =    $this->input->post('judul', true);
                    $data['tahun']      =    $this->input->post('tahun', true);
                    $data['nominal']    =    $this->input->post('nominal', true);
                    $data['keilmuan']   =    $this->input->post('keilmuan', true);
                    $data['anggota']     =    $this->input->post('anggota', true);
                    $data['luaran']     =    $this->input->post('luaran', true);
                    $data['mahasiswa1'] =    $this->input->post('mahasiswa', true);
                    $data['lokasi']     =    $this->input->post('lokasi', true);
                    $data['waktu']      =    $this->input->post('waktu', true);
                    $data['status']   =    0;

                    if ($this->M_mandiri->insert($data)) {
                        $hibah_id = $this->db->insert_id();
                        $luaran = explode(",",$this->input->post('luaran', true));
                        foreach ($luaran as $l) {
                            $item_luaran[] = [
                                'hibah_id' => $hibah_id,
                                'luaran'  => $l,
                                'tahun'  => $this->semester,
                                'kategori'  => 'pengabdian'
                            ];
                        }
                        $this->M_luaran->insert($item_luaran);                       
                        
                        redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                    } else {
                        $this->notifikasi->gagalAdd();
                        redirect('pengusul/Mandiri/pengabdian?part=input', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('laporan gagal upload');

                    redirect('pengusul/Mandiri/pengabdian?part=input', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('laporan kosong');

                redirect('pengusul/Mandiri/pengabdian?part=input', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('pengusul/Mandiri/pengabdian?part=input', 'refresh');
        }
    }

    public function perbaikan()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => '',
            ),
            array(
                'field' => 'mahasiswa',
                'label' => 'Mahasiswa',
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
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/penelitian/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 30000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'laporan_' . $this->nidn . '_penelitian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan            = $this->upload->data();
                    $data['laporan']    = $laporan['file_name'];
                    $id                  = $this->input->post('id', true);
                    $data['tahun']       = $this->input->post('tahun', true);
                    $data['judul']       = $this->input->post('judul', true);
                    $data['anggota']       = $this->input->post('anggota', true);
                    $data['keilmuan']    = $this->input->post('keilmuan', true);
                    $data['luaran']      = $this->input->post('luaran', true);
                    $data['mahasiswa1']  = $this->input->post('mahasiswa', true);
                    $data['status']    = 3;

                    $fileSblumnya = $this->M_mandiri->getOne($id)->laporan;
                    @unlink('./upload/penelitian/' . $fileSblumnya);

                    if ($this->M_mandiri->update($data, $id)) {
                   
                        $this->notifikasi->suksesEdit();
                        redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');
                    redirect('pengusul/Mandiri/penelitian?part=shoe', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('laporan kosong');
                redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('pengusul/Mandiri/penelitian?part=show', 'refresh');
        }
    }

    public function perbaikan2()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required',
            ),
            array(
                'field' => 'mahasiswa',
                'label' => 'Mahasiswa',
                'rules' => '',
            ),
            array(
                'field' => 'keilmuan',
                'label' => 'Keilmuan',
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
            if ($_FILES['laporan']['size'] > 0) {
                $config['upload_path']        = './upload/pengabdian/';
                $config['allowed_types']    = 'docx|doc|rtf';
                $config['max_size']            = 30000;
                $config['detect_mime']      = true;
                $config['file_name'] = 'laporan_' . $this->nidn . '_pengabdian_' . $this->semester;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan            = $this->upload->data();
                    $data['laporan']    = $laporan['file_name'];
                    $id                  = $this->input->post('id', true);
                    $data['tahun']       = $this->input->post('tahun', true);
                    $data['judul']       = $this->input->post('judul', true);
                    $data['anggota']       = $this->input->post('anggota', true);
                    $data['keilmuan']    = $this->input->post('keilmuan', true);
                    $data['luaran']      = $this->input->post('luaran', true);
                    $data['lokasi']    =    $this->input->post('lokasi', true);
                    $data['waktu']    =    $this->input->post('waktu', true);
                    $data['mahasiswa1']  = $this->input->post('mahasiswa', true);
                    $data['status']    = 3;

                    $fileSblumnya = $this->M_mandiri->getOne($id)->laporan;
                    @unlink('./upload/pengabdian/' . $fileSblumnya);

                    if ($this->M_mandiri->update($data, $id)) {
                   
                        $this->notifikasi->suksesEdit();
                        redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                    } else {
                        $this->notifikasi->gagalEdit();
                        redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');
                    redirect('pengusul/Mandiri/pengabdian?part=shoe', 'refresh');
                }
            } else {
                $this->notifikasi->gagalAdd('laporan kosong');
                redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('pengusul/Mandiri/pengabdian?part=show', 'refresh');
        }
    }


    public function download()
    {
        $nama_file = $this->input->get('file', true);
        $kategori = $this->input->get('kategori', true);
        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/'.$kategori.'/' . $nama_file)) {
            force_download('./upload/'.$kategori.'/' . $nama_file, NULL);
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
        if (file_exists('upload/penelitian/' . $nama_file)) {
            force_download('./upload/penelitian/' . $nama_file, NULL);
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
        $anggotas = $this->M_anggota->anggota($hibah->id);
        $mahasiswa = $this->M_hibah->mahasiswa($hibah->id);
        $params = array(
            'title'        => 'Perbaikan Usulan',
            'hibah'    => $hibah,
            'reviewers' => $reviewer,
            'anggotas'  => $anggotas,
            'mahasiswas'  => $mahasiswa,
            'tahuns'    => $tahun,
            'page'        => 'penelitian/pu'
        );
        require_once APPPATH . '../application/third_party/vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->AddPage("P", "", "", "", "", "30", "30", "30", "30", "", "", "", "", "", "", "", "", "", "", "", "A4");
        $data = $this->load->view('penelitian/lembarPengesahan', $params, TRUE);
        $mpdf->WriteHTML($data);
        $mpdf->Output();
    }

    public function pengesahan2()
    {
        $tahun = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibah = $this->M_hibah->revisi1();
        $anggotas = $this->M_anggota->anggota($hibah->id);
        $mahasiswa = $this->M_hibah->mahasiswa($hibah->id);
        $params = array(
            'title'        => 'Perbaikan Usulan',
            'hibah'    => $hibah,
            'reviewers' => $reviewer,
            'anggotas'  => $anggotas,
            'mahasiswas'  => $mahasiswa,
            'tahuns'    => $tahun,
            'page'        => 'penelitian/pu'
        );
        require_once APPPATH . '../application/third_party/vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->AddPage("P", "", "", "", "", "30", "30", "30", "30", "", "", "", "", "", "", "", "", "", "", "", "A4");
        $data = $this->load->view('penelitian/lembarPengesahan2', $params, TRUE);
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