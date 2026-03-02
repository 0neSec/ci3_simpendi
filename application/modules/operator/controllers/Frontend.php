<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Frontend extends CI_Controller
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
        $this->load->model('M_kontak');
        $this->load->model('M_panduan');
        $this->load->model('M_tentang');
        $this->load->model('M_pengumuman');
        $this->load->model('M_ejurnal');
        $this->load->model('M_baliho');
        $this->load->model('M_berita');
        $this->load->model('M_tim');
        $this->load->model('M_prakata');
        $this->load->model('M_infografis');
        $this->kontak = $this->M_kontak->all();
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
        $kontak = $this->M_kontak->all();
        $tentang = $this->M_tentang->all();
        $panduan = $this->M_panduan->all();
        $params = array(
            'title'	=> 'Setting Frontend',
            'kontak' => $kontak,
            'tentang' => $tentang,
            'panduans' => $panduan,
            'page'	=> 'frontend/frontend');
        $this->template($params);
    }

    public function update_kontak()
    {
        $id = $this->input->post('id', true);
        $config_rules = array(
            array(
                'field' => 'hari',
                'label' => 'Hari',
                'rules' => 'required'
            ),
            array(
                'field' => 'waktu',
                'label' => 'Waktu',
                'rules' => 'required'
            ),
            array(
                'field' => 'lokasi',
                'label' => 'Lokasi',
                'rules' => 'required'
            ),
            array(
                'field' => 'email',
                'label' => 'E MAIL',
                'rules' => 'required'
            ),
            array(
                'field' => 'telp',
                'label' => 'Telp',
                'rules' => 'required'
            )
        );
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['hari']	    =	$this->input->post('hari', true);
            $data['waktu']	    =	$this->input->post('waktu', true);
            $data['lokasi']	    =	$this->input->post('lokasi', true);
            $data['email']	    =	$this->input->post('email', true);
            $data['telp']	    =	$this->input->post('telp', true);

            if ($this->M_kontak->update($data, $id)) {
                $this->notifikasi->suksesEdit();

                redirect('operator/Frontend', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();

                redirect('operator/Frontend', 'refresh');
            }
            
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('operator/Frontend', 'refresh');
        }
    }

    public function update_tentang()
    {
        $id = $this->input->post('id', true);
        $config_rules = array(
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'sub_judul',
                'label' => 'Sub Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'deskripsi',
                'label' => 'Deskripsi',
                'rules' => 'required'
            )
        );
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['judul']	    =	$this->input->post('judul', true);
            $data['sub_judul']	    =	$this->input->post('sub_judul', true);
            $data['deskripsi']	    =	$this->input->post('deskripsi', false);

            if ($this->M_tentang->update($data, $id)) {
                $this->notifikasi->suksesEdit();

                redirect('operator/Frontend', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();

                redirect('operator/Frontend', 'refresh');
            }
            
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('operator/Frontend', 'refresh');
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