<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Sistem extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('log_in') == null){
            redirect('Login', 'refresh');
        }
        $this->login 	= $this->session->userdata('log_in')['is_logged_in'];
        $this->id		= $this->session->userdata('log_in')['id'];
        $this->name		= $this->session->userdata('log_in')['name'];
        $this->role	    = $this->session->userdata('log_in')['role'];
        $this->prodi	= $this->session->userdata('log_in')['prodi'];
        $this->username	= $this->session->userdata('log_in')['username'];
        if (empty($this->login) && ($this->role != 'operator')) {
            redirect('Login', 'refresh');
        }
        $this->logout  = base_url('Login/logout');
        $this->u3		= $this->uri->segment(3);
        $this->u4		= $this->uri->segment(4);
        $this->u5		= $this->uri->segment(5);
        $this->u6		= $this->uri->segment(6);
        $this->load->model('M_Universal');
        $this->load->model('M_tahun');
        $this->load->model('M_prodi');
        $this->load->model('M_user');
        $this->load->model('M_hadiah');
        $this->load->model('M_kontrol');
        $this->load->model('M_pejabat');
        $this->load->model('M_status');
        $this->load->model('M_jenis');
        $data = $this->M_Universal->getOne(array("id" => $this->id), "users");
        if (file_exists('upload/profil/'.$data->foto)) {
            $this->foto = base_url('upload/profil/'.$data->foto);
        } else {
            $this->foto = base_url('assets/adminto/assets/images/users/avatar-1.jpg');
        }
        $this->load->helper(array('file', 'resize','download'));
        $this->load->library('form_validation');
    }
    public function index()
    {
        
        ini_set('date.timezone', 'Asia/Jakarta'); 
        $today = date('Y-m-d H:i:s'); $awal = $this->M_kontrol->all()->awal; $akhir = $this->M_kontrol->all()->akhir;
        $awal2 = $this->M_kontrol->reward()->awal; $akhir2 = $this->M_kontrol->reward()->akhir;
        $id=	1;
        if (($today <= $akhir) && ($today >= $awal)) {
            $data['penerimaan_usulan']=	'on';
            $this->M_kontrol->update($data, $id);
        } else {
            $data['penerimaan_usulan']=	'off';
            $this->M_kontrol->update($data, $id);
        }
        if (($today <= $akhir2) && ($today >= $awal2)) {
            $data['penerimaan_usulan']=	'on';
            $this->M_kontrol->update($data, 2);
        } else {
            $data['penerimaan_usulan']=	'off';
            $this->M_kontrol->update($data, 2);
        }
        $jenis = $this->M_jenis->all();
        $status = $this->M_status->all();
        $pejabat = $this->M_pejabat->all();
        $kontrol = $this->M_kontrol->all();
        $kontrol2 = $this->M_kontrol->reward();
        $tahun = $this->M_tahun->all();
        $batch = ['Batch 1', 'Batch 2', 'Batch 3', 'Batch 4'];
        $hadiah = $this->M_hadiah->all();
        $prodi = $this->M_prodi->all();
        $params = array(
            'title'	=> 'Kontrol Sistem',
            'statuss' => $status,
            'jenises' => $jenis,
            'pejabats' => $pejabat,
            'kontrols' => $kontrol,
            'kontrols2' => $kontrol2,
            'prodis' => $prodi,
            'hadiahs' => $hadiah,
            'tahuns'=> $tahun,
            'batchs'=> $batch,
            'page'	=> 'sistem/sistem');
        $this->template($params);
    }

    public function store()
    {
        $config_rules = array(
            array(
                'field' => 'semester',
                'label' => 'Semester',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['tahun']=	$this->input->post('semester', true);

            if ($this->M_tahun->insert($data)) {
                        
                $this->notifikasi->suksesAdd();

                $this->index();
            } else {
                $this->notifikasi->gagalAdd();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function store_prodi()
    {
        $config_rules = array(
            array(
                'field' => 'prodi',
                'label' => 'Prodi',
                'rules' => 'required'
            ),
            array(
                'field' => 'fakultas',
                'label' => 'Fakultas',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['prodi']=	$this->input->post('prodi', true);
            $data['fakultas']=	$this->input->post('fakultas', true);

            if ($this->M_prodi->insert($data)) {
                        
                $this->notifikasi->suksesAdd();

                $this->index();
            } else {
                $this->notifikasi->gagalAdd();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function store_hadiah()
    {
        $config_rules = array(
            array(
                'field' => 'kategori',
                'label' => 'Kategori',
                'rules' => 'required'
            ),
            array(
                'field' => 'reward',
                'label' => 'Reward',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['kategori']=	$this->input->post('kategori', true);
            $data['reward']=	$this->input->post('reward', true);

            if ($this->M_hadiah->insert($data)) {
                        
                $this->notifikasi->suksesAdd();

                $this->index();
            } else {
                $this->notifikasi->gagalAdd();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function store_pejabat()
    {
        $config_rules = array(
            array(
                'field' => 'nama',
                'label' => 'Nama',
                'rules' => 'required'
            ),
            array(
                'field' => 'jabatan',
                'label' => 'Jabatan',
                'rules' => 'required'
            ),
            array(
                'field' => 'nipy',
                'label' => 'NIPY',
                'rules' => 'required'
            ),
            array(
                'field' => 'fakultas',
                'label' => 'Fakultas',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['nama']=	$this->input->post('nama', true);
            $data['jabatan']=	$this->input->post('jabatan', true);
            $data['nipy']=	$this->input->post('nipy', true);
            $data['fakultas']=	$this->input->post('fakultas', true);

            if ($this->M_pejabat->insert($data)) {
                        
                $this->notifikasi->suksesAdd();

                $this->index();
            } else {
                $this->notifikasi->gagalAdd();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function store_jenis()
    {
        $config_rules = array(
            array(
                'field' => 'jenis',
                'label' => 'Jenis',
                'rules' => 'required'
            ),
            array(
                'field' => 'berkas_pendukung',
                'label' => 'Berkas Pendukung',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['jenis']=	$this->input->post('jenis', true);
            $data['berkas_pendukung']=	$this->input->post('berkas_pendukung', true);

            if ($this->M_jenis->insert($data)) {
                        
                $this->notifikasi->suksesAdd();

                $this->index();
            } else {
                $this->notifikasi->gagalAdd();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update()
    {
        $config_rules = array(
            array(
                'field' => 'semester',
                'label' => 'Semester',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['tahun']=	$this->input->post('semester', true);
            $id=	$this->input->post('id', true);

            if ($this->M_tahun->update($data, $id)) {
                        
                $this->notifikasi->suksesEdit();

                $this->index();
            } else {
                $this->notifikasi->gagalEdit();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update_prodi()
    {
        $config_rules = array(
            array(
                'field' => 'prodi',
                'label' => 'Prodi',
                'rules' => 'required'
            ),
            array(
                'field' => 'fakultas',
                'label' => 'Fakultas',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['prodi']=	$this->input->post('prodi', true);
            $data['fakultas']=	$this->input->post('fakultas', true);
            $id=	$this->input->post('id', true);

            if ($this->M_prodi->update($data, $id)) {
                        
                $this->notifikasi->suksesEdit();

                $this->index();
            } else {
                $this->notifikasi->gagalEdit();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update_hadiah()
    {
        $config_rules = array(
            array(
                'field' => 'kategori',
                'label' => 'Kategori',
                'rules' => 'required'
            ),
            array(
                'field' => 'reward',
                'label' => 'Reward',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['kategori']=	$this->input->post('kategori', true);
            $data['reward']=	$this->input->post('reward', true);
            $id=	$this->input->post('id', true);

            if ($this->M_hadiah->update($data, $id)) {
                        
                $this->notifikasi->suksesEdit();

                $this->index();
            } else {
                $this->notifikasi->gagalEdit();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update_kontrol()
    {
        $config_rules = array(
            array(
                'field' => 'semester_aktif',
                'label' => 'Semester Aktif',
                'rules' => 'required'
            ),
            array(
                'field' => 'tanggal_awal',
                'label' => 'Tanggal Awal',
                'rules' => 'required'
            ),
            array(
                'field' => 'tanggal_akhir',
                'label' => 'Tanggal Akhir',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['semester_aktif']=	$this->input->post('semester_aktif', true);
            $data['penerimaan_usulan']=	$this->input->post('penerimaan_usulan', true);
            $data['awal']=	$this->input->post('tanggal_awal', true);
            $data['akhir']=	$this->input->post('tanggal_akhir', true);
            $id=	$this->input->post('id', true);

            if ($this->M_kontrol->update($data, $id)) {
                        
                $this->notifikasi->suksesEdit();

                $this->index();
            } else {
                $this->notifikasi->gagalEdit();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update_pejabat()
    {
        $config_rules = array(
            array(
                'field' => 'nama',
                'label' => 'Nama',
                'rules' => 'required'
            ),
            array(
                'field' => 'jabatan',
                'label' => 'Jabatan',
                'rules' => 'required'
            ),
            array(
                'field' => 'nipy',
                'label' => 'NIPY',
                'rules' => 'required'
            ),
             array(
                'field' => 'fakultas',
                'label' => 'Fakultas',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['nama']=	$this->input->post('nama', true);
            $data['jabatan']=	$this->input->post('jabatan', true);
            $data['nipy']=	$this->input->post('nipy', true);
            $data['fakultas']=	$this->input->post('fakultas', true);
            $id=	$this->input->post('id', true);

            if ($this->M_pejabat->update($data, $id)) {
                        
                $this->notifikasi->suksesEdit();

                $this->index();
            } else {
                $this->notifikasi->gagalEdit();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update_status()
    {
        $config_rules = array(
            array(
                'field' => 'status',
                'label' => 'Status',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['status']=	$this->input->post('status', true);
            $id=	$this->input->post('id', true);

            if ($this->M_status->update($data, $id)) {
                        
                $this->notifikasi->suksesEdit();

                $this->index();
            } else {
                $this->notifikasi->gagalEdit();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update_jenis()
    {
        $config_rules = array(
            array(
                'field' => 'jenis',
                'label' => 'Jenis',
                'rules' => 'required'
            ),
            array(
                'field' => 'berkas_pendukung',
                'label' => 'Berkas Pendukung',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['jenis']=	$this->input->post('jenis', true);
            $data['berkas_pendukung']=	$this->input->post('berkas_pendukung', true);
            $id=	$this->input->post('id', true);

            if ($this->M_jenis->update($data, $id)) {
                        
                $this->notifikasi->suksesEdit();

                $this->index();
            } else {
                $this->notifikasi->gagalEdit();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function delete()
    {
        $id = $this->input->get('id', true);
        $tabel = $this->input->get('tabel', true);
        $delete = $this->M_Universal->delete('id ='.$id, $tabel);
        ($delete) ? $this->notifikasi->suksesHapus() : $this->notifikasi->gagalHapus();
        $this->index();
    }

    public function template($params = array())
    {
        if (count( (array)$params) > 0) {
            if ($this->role == 'operator') {
                $params['menu']	= 'menu/menu';
            } else {
                redirect('Login', 'refresh');
            }
            $this->load->view('template', $params);
        } else {
            redirect('Login', 'refresh');
        }
    }

}