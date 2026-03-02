<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Hki extends CI_Controller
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
        $this->load->model('M_hki');
        $this->load->model('M_user');
        $this->load->model('M_hibah');
        $this->load->model('M_jenis');
        $this->load->model('M_pencipta');
        $this->load->model('M_kontrol');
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
        $jenis = $this->M_jenis->all();
        $data = $this->M_hki->all();
        $params = array(
            'title'	=> 'HKI',
            'jenises' => $jenis,
            'datas' => $data,
            'page'	=> 'luaran/hki');
        $this->template($params);
    }

    public function store()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'jenis',
                'label' => 'Jenis',
                'rules' => 'required'
            ),
            array(
                'field' => 'rupa',
                'label' => 'Rupa',
                'rules' => 'required'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'

            ),
            array(
                'field' => 'nidn1',
                'label' => 'NIDN 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'nama1',
                'label' => 'Nama 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'kewarganegaraan1',
                'label' => 'Nama 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'alamat1',
                'label' => 'Alamat 1',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['file']['size'] > 0) {
                $nama  = $this->input->post('nama1', true);
                $tahun	=	$this->input->post('tahun', true);
                $config['upload_path']		= './upload/hki/';
                $config['allowed_types']	= 'rar|zip';
                $config['max_size']         = 30000;
                $config['detect_mime']	  = true;
                $config['file_name']	  = 'HKI_'.$nama.'_'.$tahun;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('file')) {
                    $file 			= $this->upload->data();
                    $data['dokumen']	= $file['file_name'];
                    $data['tahun']	=	$this->input->post('tahun', true);
                    $data['jenis']	=	$this->input->post('jenis', true);
                    $data['rupa']	=	$this->input->post('rupa', true);
                    $data['judul']	=	$this->input->post('judul', true);

                    if ($this->M_hki->insert($data)) {
                        for ($i=1; $i < 6; $i++) {
                            if (!empty($this->input->post('nama'.$i, true))) {
                            $item[] = [
                                'hki_id' => $this->db->insert_id(),
                                'nama'  => $this->input->post('nama'.$i, true),
                                'nidn'  => $this->input->post('nidn'.$i, true),
                                'alamat'  => $this->input->post('alamat'.$i, true),
                                'kewarganegaraan'  => $this->input->post('kewarganegaraan'.$i, true)
                            ];} 
                        }
                        if ($this->M_pencipta->insert($item)) {}
                        
                        $this->notifikasi->suksesAdd();

                        $this->index();
                    } else {
                        $this->notifikasi->gagalAdd();

                        $this->index();
                    }
                    
                } else {
                    $this->notifikasi->gagalAdd('file gagal upload');

                    $this->index();
                }
            } else {
                $this->notifikasi->gagalAdd('file kosong');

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
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'jenis',
                'label' => 'Jenis',
                'rules' => 'required'
            ),
            array(
                'field' => 'rupa',
                'label' => 'Rupa',
                'rules' => 'required'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'nomor_pendaftaran',
                'label' => 'No Pendafataran',
                'rules' => 'required'
            ),
            array(
                'field' => 'nomor_hki',
                'label' => 'No HKI',
                'rules' => 'required'
            ),
            array(
                'field' => 'keterangan',
                'label' => 'Keterangan',
                'rules' => 'required'
            ),
            array(
                'field' => 'nidn1',
                'label' => 'NIDN 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'nama1',
                'label' => 'Nama 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'kewarganegaraan1',
                'label' => 'Kewarganegaraan 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'alamat1',
                'label' => 'Alamat 1',
                'rules' => 'required'
            )
        );
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $id   =  $this->input->post('id', true);
            $file_sebelumnya = $this->M_hki->getOne($id);
            $data['sertifikat'] = $file_sebelumnya->sertifikat;

            if ($_FILES['file']['size'] > 0) {
                $nama  = $this->input->post('nama1', true);
                $tahun	=	$this->input->post('tahun', true);
                $config['upload_path']		= './upload/hki/';
                $config['allowed_types']	= 'pdf';
                $config['max_size']         = 30000;
                $config['detect_mime']	  = true;
                $config['file_name']	  = 'HKI_'.$nama.'_'.$tahun;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('file')) {
                    $file 			= $this->upload->data();
                    $data['sertifikat']	= $file['file_name'];
                    @unlink('./upload/hki/'.$fileSblumnya->sertifikat);
                    
                } else {
                    $this->notifikasi->gagalAdd('file gagal upload');

                    $this->index();
                }
            }
                    $data['tahun']	=	$this->input->post('tahun', true);
                    $data['jenis']	=	$this->input->post('jenis', true);
                    $data['rupa']	=	$this->input->post('rupa', true);
                    $data['judul']	=	$this->input->post('judul', true);
                    $data['nomor_pendaftaran']	=	$this->input->post('nomor_pendaftaran', true);
                    $data['nomor_hki']	=	$this->input->post('nomor_hki', true);
                    $data['keterangan']	=	$this->input->post('keterangan', true);

                    if ($this->M_hki->update($data, $id)) {
                        $i =1;  
                        foreach ($this->M_pencipta->pencipta($id) as $pencipta){
                            $item[] = [
                                'hki_id' => $id,
                                'nama'  => $this->input->post('nama'.$i, true),
                                'nidn'  => $this->input->post('nidn'.$i, true),
                                'alamat'  => $this->input->post('alamat'.$i, true),
                                'kewarganegaraan'  => $this->input->post('kewarganegaraan'.$i, true)
                            ];
                        $i++;}
                        $this->M_pencipta->delete($id);
                        $this->M_pencipta->insert($item);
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
        $id = $this->input->get("id", true);
        $file_sebelumnya = $this->M_hki->getOne($id);
        unlink('./upload/hki/'.$file_sebelumnya->sertifikat);
        unlink('./upload/hki/'.$file_sebelumnya->dokumen);

        $delete = $this->M_hki->delete($id);
        ($delete) ? $this->notifikasi->suksesHapus() : $this->notifikasi->gagalHapus();
        $this->index();
    }

    public function verifikasi()
    {
        $id = $this->input->get("id", true);
        $data['verifikasi']= 1;
        if ($this->M_hki->update($data, $id)) {
                        
            $this->notifikasi->suksesEdit('Sukses Verifiaksi');

            $this->index();
        } else {
            $this->notifikasi->gagalEdit('Gagal Verifikasi');

            $this->index();
        }
    }

    public function tVerifikasi()
    {
        $id = $this->input->get("id", true);
        $data['verifikasi']= 2;
        if ($this->M_hki->update($data, $id)) {
                        
            $this->notifikasi->suksesEdit('Sukses Set Tidak Terverifiaksi');

            $this->index();
        } else {
            $this->notifikasi->gagalEdit('Gagal Set Tidak Terverifiaksi');

            $this->index();
        }
    }

    public function download()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == ''){
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/hki/'.$nama_file)) {
            force_download('./upload/hki/'.$nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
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