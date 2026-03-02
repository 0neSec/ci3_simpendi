<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('string', 'cookie'));
        $this->load->model('M_Universal');
    }
    
    public function index()
    {
        if ($this->session->userdata('log_in')) {
            $this->role = $this->session->userdata('log_in')['role'];
            redirect($this->role);
        } else {
            $data = array(
                'username' => set_value('username'),
                'password' => set_value('password'),
                'remember' => set_value('remember')
            );
            $this->load->view('admin/login', $data);
        }
    }

    public function proses()
    {
        $username 	= addslashes(trim($this->input->post('username', true)));
        $password 	= addslashes(trim($this->input->post('password', true)));
        $remember = $this->input->post('remember');
        $this->load->model('M_login');
        $row = $this->M_login->validasi_adm($username, $password);

        if ($row != null) {
            $this->_daftarkan_session($row);
        } else {
            $this->notifikasi->failLogin();
            redirect('Login', 'refresh');
        }
    }

    public function _daftarkan_session($row)
    {
        if ($row['role'] == 'xreviewer'){
            $this->notifikasi->failLogin('mohon maaf anda bukan lagi seorang reviewer');
            redirect('Login', 'refresh');
        }
        array_merge($row, array('is_logged_in' =>true));
        $this->session->set_userdata('log_in', $row);
        redirect($row['role']);
    }
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('Login');
    }
}
