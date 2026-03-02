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
        if (empty($this->login) && ($this->role != 'kaprodi')) {
            redirect('Login', 'refresh');
        }
        $this->logout  = base_url('Login/logout');
        $this->u3        = $this->uri->segment(3);
        $this->u4        = $this->uri->segment(4);
        $this->u5        = $this->uri->segment(5);
        $this->u6        = $this->uri->segment(6);
        $this->load->model('M_Universal');
        $this->load->model('M_hibah');
        $this->load->model('M_anggota');
        $this->load->model('M_user');
        $this->load->model('M_penilaian');
        $this->load->model('M_kontrol');
        $this->semester = $this->M_kontrol->all()->semester_aktif;
        $data = $this->M_Universal->getOne(array("id" => $this->id), "users");
        if (file_exists('upload/profil/' . $data->foto)) {
            $this->foto = base_url('upload/profil/' . $data->foto);
        } else {
            $this->foto = base_url('assets/adminto/assets/images/users/avatar-1.jpg');
        }
        $this->load->helper(array('file', 'resize', 'download'));
        $this->load->library('form_validation');
    }
    public function index()
    {
        $usulan     = $this->M_hibah->usulanBaru2();
        $params = array(
            'title'        => 'Proposal',
            'usulan'    => $usulan,
            'page'      => 'pengabdian/ub'
        );
        $this->template($params);
    }

    public function acc_kaprodi()
    {
        $id = $this->input->post('id', true);
        $aksi = $this->input->post('aksi', true);
        $komentar = $this->input->post('komentar', true);

        if (!$id || !in_array($aksi, ['acc', 'tolak'])) {
            $this->notifikasi->gagalEdit();
            redirect($_SERVER['HTTP_REFERER']);
            return;
        }
        $hibah = $this->db->get_where('hibahs', ['id' => $id])->row();
        $data_update = [
            'acc_kaprodi' => $aksi,
            'comment_kaprodi' => $komentar
        ];

        if ($hibah && $hibah->status_p == 3) {
            $data_update['status_p'] = 1;
        }

        if ($this->M_hibah->update($data_update, $id)) {
            if ($aksi == 'acc') {
                $log = [
                    'hibah_id' => $id,
                    'status'   => 1,
                    'jenis'    => 'proposal',
                    'nama'     => 'Proposal telah di ACC Kaprodi',
                    'comment'  => $komentar
                ];
            } else {
                $log = [
                    'hibah_id' => $id,
                    'status'   => 1,
                    'jenis'    => 'proposal',
                    'nama'     => 'Proposal ditolak oleh Kaprodi',
                    'comment'  => $komentar
                ];
            }

            $this->M_hibah->insert_log($log);
            $this->notifikasi->suksesEdit();
        } else {
            $this->notifikasi->gagalEdit();
        }

        redirect($_SERVER['HTTP_REFERER']);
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

    public function tanggal()
    {
        $tanggal = '';
        date_default_timezone_set('Asia/Jakarta');
        switch (date('M')) {
            case 'Jan':
                $tanggal = 'Januari ' . date('Y');
                break;
            case 'Feb':
                $tanggal = 'Februari ' . date('Y');
                break;
            case 'Mar':
                $tanggal = 'Maret ' . date('Y');
                break;
            case 'Apr':
                $tanggal = 'April ' . date('Y');
                break;
            case 'May':
                $tanggal = 'Mei ' . date('Y');
                break;
            case 'Jun':
                $tanggal = 'Juni ' . date('Y');
                break;
            case 'Jul':
                $tanggal = 'Juli ' . date('Y');
                break;
            case 'Aug':
                $tanggal = 'Agustus ' . date('Y');
                break;
            case 'Sep':
                $tanggal = 'September ' . date('Y');
                break;
            case 'Oct':
                $tanggal = 'Oktober ' . date('Y');
                break;
            case 'Nov':
                $tanggal = 'November ' . date('Y');
                break;
            case 'Dec':
                $tanggal = 'Desember ' . date('Y');
                break;
            default:
                $tanggal = date('M Y');
                break;
        }
        return $tanggal;
    }


    public function template($params = array())
    {
        if (count((array)$params) > 0) {
            if ($this->role == 'kaprodi') {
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
/* End of file Belakang.php */
/* Location: ./application/controllers/Belakang.php */