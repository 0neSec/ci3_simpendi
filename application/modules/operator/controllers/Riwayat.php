<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Riwayat extends CI_Controller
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
        if (empty($this->login) && ($this->role != 'operator')) {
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
        $this->load->model('M_kontrol');
        $this->semester = $this->M_kontrol->all()->semester_aktif;
        $data = $this->M_Universal->getOne(array("id" => $this->id), "users");
        if (file_exists('upload/profil/' . $data->foto)) {
            $this->foto = base_url('upload/profil/' . $data->foto);
        } else {
            $this->foto = base_url('assets/adminto/assets/images/users/avatar-1.jpg');
        }
        $this->load->helper(array('file', 'resize', 'download'));
    }

    public function index()
    {
        $hibahs = $this->M_hibah->all();
        $params = array(
            'title'        => 'Riwayat',
            'hibahs'    => $hibahs,
            'page'        => 'riwayat'
        );
        $this->template($params);
    }

    public function penelitian()
    {
        $data['tahun_list'] = $this->db->select('tahun')->group_by('tahun')->order_by('tahun', 'DESC')->get('hibahs')->result();
        $data['prodi_list'] = $this->db->select('prodi')->group_by('prodi')->order_by('prodi', 'ASC')->get('hibahs')->result();

        $params = array(
            'title' => 'Riwayat Penelitian',
            'page'  => 'penelitian/riwayat',
            'tahun_list' => $data['tahun_list'],
            'prodi_list' => $data['prodi_list']
        );
        $this->template($params);
    }

    public function data_penelitian()
    {
        $tahun = $this->input->post('tahun');
        $prodi = $this->input->post('prodi');

        $list = $this->M_hibah->get_datatables('penelitian', $tahun, $prodi);
        $note = '';
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $al) {
            if ($al->status_p == 0) {
                $note = '<span class="badge badge-success pull-left m-t-20">Draft</span>';
            }
            $row = array();
            $row[] = $al->tahun;
            $row[] = '<a href="' . base_url('operator/Riwayat/download?file=' . $al->proposal . '&kategori=' . $al->kategori) . '" class="btn btn-info btn-rounded waves-effect waves-light"><i class="fa fa-file-word-o"></i></a><br>' . $note;
            $row[] = '<a href="' . base_url('operator/Riwayat/download2?file=' . $al->laporan . '&kategori=' . $al->kategori) . '" class="btn btn-info btn-rounded waves-effect waves-light"><i class="fa fa-file-word-o"></i></a>';
            $row[] = $al->judul;
            $row[] = $this->M_user->ketua($al->user_id)->name;
            $row[] = $this->M_user->ketua($al->user_id)->nidn;

            $angg = '';
            foreach ($this->M_anggota->anggota($al->id) as $anggota) {
                $angg  .= ' ' . $this->M_user->anggota($anggota->user_id)->name . ', ';
            }

            $row[] = $angg;
            $row[] = $al->prodi;
            $row[] = 'Rp. ' . number_format($al->nominal);
            $data[] = $row;
            $note = '';
        }
        $output = array(
            "draw" => (!isset($_POST['draw'])) ? 1 : $_POST['draw'],
            "recordsTotal" => $this->M_hibah->count_all('penelitian', $tahun, $prodi),
            "recordsFiltered" => $this->M_hibah->count_filtered('penelitian', $tahun, $prodi),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function pengabdian()
    {
        $data['tahun_list'] = $this->db->select('tahun')->group_by('tahun')->order_by('tahun', 'DESC')->get('hibahs')->result();
        $data['prodi_list'] = $this->db->select('prodi')->group_by('prodi')->order_by('prodi', 'ASC')->get('hibahs')->result();

        $params = array(
            'title'       => 'Riwayat Pengabdian',
            'page'        => 'pengabdian/riwayat',
            'tahun_list'  => $data['tahun_list'],
            'prodi_list'  => $data['prodi_list']
        );
        $this->template($params);
    }

    public function data_pengabdian()
    {
        $tahun = $this->input->post('tahun');
        $prodi = $this->input->post('prodi');

        $list = $this->M_hibah->get_datatables('pengabdian', $tahun, $prodi);
        $note = '';

        $data = array();
        $no = $_POST['start'];
        foreach ($list as $al) {
            if ($al->status_p == 0) {
                $note = '<span class="badge badge-success pull-left m-t-20">Draft</span>';
            }
            $row = array();
            $row[] = $al->tahun;
            $row[] = '<a href="' . base_url('operator/Riwayat/download?file=' . $al->proposal . '&kategori=' . $al->kategori) . '" class="btn btn-info btn-rounded waves-effect waves-light">
            <i class="fa fa-file-word-o"></i></a><br>' . $note;
            $row[] = '<a href="' . base_url('operator/Riwayat/download2?file=' . $al->laporan . '&kategori=' . $al->kategori) . '" class="btn btn-info btn-rounded waves-effect waves-light">
            <i class="fa fa-file-word-o"></i></a>';
            $row[] = $al->judul;
            $row[] = $this->M_user->ketua($al->user_id)->name;
            $row[] = $this->M_user->ketua($al->user_id)->nidn;

            $angg = '';
            foreach ($this->M_anggota->anggota($al->id) as $anggota) {
                $angg .= ' ' . $this->M_user->anggota($anggota->user_id)->name . ', ';
            }

            $row[] = $angg;
            $row[] = $al->prodi;
            $row[] = 'Rp. ' . number_format($al->nominal);
            $data[] = $row;
            $note = '';
        }

        $output = array(
            "draw" => (!isset($_POST['draw'])) ? 1 : $_POST['draw'],
            "recordsTotal" => $this->M_hibah->count_all('pengabdian', $tahun, $prodi),
            "recordsFiltered" => $this->M_hibah->count_filtered('pengabdian', $tahun, $prodi),
            "data" => $data,
        );
        echo json_encode($output);
    }


    public function download()
    {
        $nama_file = $this->input->get('file', true);
        $kategori = $this->input->get('kategori', true);
        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/' . $kategori . '/proposal/' . $nama_file)) {
            force_download('./upload/' . $kategori . '/proposal/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function download2()
    {
        $nama_file = $this->input->get('file', true);
        $kategori = $this->input->get('kategori', true);
        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/' . $kategori . '/laporan/' . $nama_file)) {
            force_download('./upload/' . $kategori . '/laporan/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function template($params = array())
    {
        if (count((array)$params) > 0) {
            if ($this->role == 'operator') {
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
