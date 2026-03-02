<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Riwayat extends CI_Controller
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
        if (empty($this->login) && ($this->role != 'keuangan')) {
            redirect('Login', 'refresh');
        }
        $this->logout  = base_url('Login/logout');
        $this->u3		= $this->uri->segment(3);
        $this->u4		= $this->uri->segment(4);
        $this->u5		= $this->uri->segment(5);
        $this->u6		= $this->uri->segment(6);
        $this->load->model('M_Universal');
        $this->load->model('M_hibah');
        $this->load->model('M_anggota');
        $this->load->model('M_user');
        $this->load->model('M_penilaian');
        $this->load->model('M_Sk');
        $this->load->model('M_kontrol');
        $this->semester = $this->M_kontrol->all()->semester_aktif;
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
        $params = array(
            'title'	    => 'Riwayat',
            'page'	    => 'riwayat');
        $this->template($params);
    }

    public function data_hibah()
    {
        $list = $this->M_hibah->get_datatables();

        $data = array();
        $no = $_POST['start'];
        foreach ($list as $al) {
            $row = array();
            $row[] = $al->tahun;		
            $row[] = $al->kategori;		
            $row[] = $this->M_user->ketua($al->user_id)->name;			
            $row[] = $this->M_user->ketua($al->user_id)->nidn;
            $row[] = $al->judul;	
            $row[] = 'Rp. '.number_format($al->nominal);
            $data[] = $row;
        }
        $output = array(
            "draw" => (!isset($_POST['draw']))? 1:$_POST['draw'],
            "recordsTotal" => $this->M_hibah->count_all(),
            "recordsFiltered" => $this->M_hibah->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function download()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == ''){
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/penelitian/proposal/'.$nama_file)) {
            force_download('./upload/penelitian/proposal/'.$nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
    }

    public function template($params = array())
    {
        if (count( (array)$params) > 0) {
            if ($this->role == 'keuangan') {
                $params['menu']	= 'menu/menu';
            } else {
                redirect('warning', 'refresh');
            }
            $this->load->view('template', $params);
        } else {
            redirect('warning', 'refresh');
        }
    }
}
/* End of file Belakang.php */
/* Location: ./application/controllers/Belakang.php */
