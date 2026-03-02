<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Review extends CI_Controller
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
        if (empty($this->login) && ($this->role != 'dpengabdian')) {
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
        $reviewer = $this->M_user->reviewers();
        $usulan = $this->M_hibah->usulanBaru();
        $perbaikan  = $this->M_hibah->perbaikanUsulan();
        $params = array(
            'title'     => 'Usulan Baru',
            'reviewers' => $reviewer,
            'usulan'    => $usulan,
            'perbaikan' => $perbaikan,
            'page'      => 'ub'
        );
        $this->template($params);
    }

    public function set_reviewer()
    {
        $config_rules = array(
            array(
                'field' => 'reviewer1',
                'label' => 'Reviewer 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'reviewer2',
                'label' => 'Reviewer 2',
                'rules' => 'required'
            ),
            array(
                'field' => 'id',
                'label' => 'id',
                'rules' => 'required'
            ),
        );
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['reviewer1_id']        =    $this->input->post('reviewer1', true);
            $data['reviewer2_id']        =    $this->input->post('reviewer2', true);
            $id                         = $this->input->post('id', true);

            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'comment'  => 'Set Reviewer',
                    'nama'  => $this->name
                ];
                $this->M_hibah->update_log($log, $id, 1);
                $this->notifikasi->suksesEdit();
                redirect('dpengabdian/Review', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();
                redirect('dpengabdian/Review', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            $this->index();
        }
    }

    public function penilaian()
    {
        $config_rules = array(
            array(
                'field' => 'comment',
                'label' => 'Comment',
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
            $comment = $this->input->post('comment', true);
            $id    = $this->input->post('id', true);

            $hibah = $this->M_hibah->getOne($id);
            $data['comment'] = $hibah->comment . ' ' . $this->name . ' => ' . $comment . '.<br>';
            if ($this->M_hibah->update($data, $id)) {$log = [
                'hibah_id' => $id,
                'status'  => '1',
                'jenis'  => 'proposal',
                'nama'  => $this->name,
                'comment'  => $comment
                ];
                $this->M_hibah->insert_log($log);
                $this->notifikasi->suksesEdit('comment berhasil diberikan');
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

    public function pu()
    {
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->perbaikanUsulan();
        $params = array(
            'title'        => 'Perbaikan Usulan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'page'        => 'pu'
        );
        $this->template($params);
    }

    public function perbaikan()
    {
        $id    = $this->input->post('id', true);
        $hibah = $this->M_hibah->getOne($id);

        $config_rules = array(
            array(
                'field' => 'comment',
                'label' => 'Comment',
                'rules' => ''
            ),
            array(
                'field' => 'status',
                'label' => 'status',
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
            $data['status_p'] = $this->input->post('status', true);
            $data['date_proposal'] = '';
            if ($data['status_p'] == 5) {
                $data['date_proposal'] = $this->tanggal();
            }else{
                if ($hibah->acc_reviewer1 == '' || $hibah->acc_reviewer1 == 0){
                    $data['acc_reviewer1'] = 3;
                }
                if ($hibah->acc_reviewer2 == '' || $hibah->acc_reviewer2 == 0){
                    $data['acc_reviewer2'] = 3;
                }
            }
            $comment = $this->input->post('comment', true);
            $id    = $this->input->post('id', true);

            $hibah = $this->M_hibah->getOne($id);
            $data['comment'] = $hibah->comment . ' ------- Catatan revisi ulang -------<br>' . $this->name . ' => ' . $comment . '.<br>';
            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'hibah_id' => $id,
                    'status'  => $this->input->post('status', true),
                    'jenis'  => 'proposal',
                    'nama'  => $this->name,
                    'comment'  => $comment
                ];
                $this->M_hibah->insert_log($log);
                $this->notifikasi->suksesEdit('');
                redirect('dpengabdian/Review', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();
                redirect('dpengabdian/Review', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('dpengabdian/Review', 'refresh');
        }
    }

    public function lp()
    {
        $reviewer = $this->M_user->reviewers();
        $pendahuluan = $this->M_hibah->laporanPendahuluan();
        $perbaikan = $this->M_hibah->laporanPerbaikan();
        $params = array(
            'title'        => 'Laporan pendahuluan',
            'reviewers' => $reviewer,
            'pendahuluan'    => $pendahuluan,
            'perbaikan'    => $perbaikan,
            'page'        => 'lp'
        );
        $this->template($params);
    }

    public function review_laporan()
    {
        $id    = $this->input->post('id', true);
        $hibah = $this->M_hibah->getOne($id);

        $config_rules = array(
            array(
                'field' => 'comment',
                'label' => 'Comment',
                'rules' => ''
            ),
            array(
                'field' => 'status',
                'label' => 'status',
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
            $data['status_l'] = $this->input->post('status', true);            
            $data['date_laporan'] = '';
            if ($data['status_l'] == 5) {
                $data['date_laporan'] = $this->tanggal();
            } else {
                if ($hibah->lap_reviewer1 == '' || $hibah->lap_reviewer1 == 0){
                    $data['lap_reviewer1'] = 3;
                }
                if ($hibah->lap_reviewer2 == '' || $hibah->lap_reviewer2 == 0){
                    $data['lap_reviewer2'] = 3;
                }
            }
            $comment = $this->input->post('comment', true);
            $id    = $this->input->post('id', true);

            $hibah = $this->M_hibah->getOne($id);
            $data['comment'] = $hibah->comment . ' ------- Catatan revisi laporan -------<br>' . $this->name . ' => ' . $comment . '.<br>';
            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'hibah_id' => $id,
                    'status'  => $this->input->post('status', true),
                    'jenis'  => 'laporan',
                    'nama'  => $this->name,
                    'comment'  => $this->input->post('comment', true)
                ];
                $this->M_hibah->insert_log($log);
                $this->notifikasi->suksesEdit('');
                redirect('dpengabdian/Review/lp', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();
                redirect('dpengabdian/Review/lp', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('dpengabdian/Review/lp', 'refresh');
        }
    }

    public function pl()
    {
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->laporanPerbaikan();
        $params = array(
            'title'        => 'Perbaikan Laporan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'page'        => 'pl'
        );
        $this->template($params);
    }

    public function perbaikan_laporan()
    {
        $id    = $this->input->post('id', true);
        $hibah = $this->M_hibah->getOne($id);

        $config_rules = array(
            array(
                'field' => 'comment',
                'label' => 'Comment',
                'rules' => ''
            ),
            array(
                'field' => 'status',
                'label' => 'status',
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
            $data['status_l'] = $this->input->post('status', true);            
            $data['date_laporan'] = '';
            if ($data['status_l'] == 5) {
                $data['date_laporan'] = $this->tanggal();
            } else {
                if ($hibah->lap_reviewer1 == '' || $hibah->lap_reviewer1 == 0){
                    $data['lap_reviewer1'] = 3;
                }
                if ($hibah->lap_reviewer2 == '' || $hibah->lap_reviewer2 == 0){
                    $data['lap_reviewer2'] = 3;
                }
            }
            $comment = $this->input->post('comment', true);
            $id    = $this->input->post('id', true);

            $hibah = $this->M_hibah->getOne($id);
            $data['comment'] = $hibah->comment . ' ------- Catatan revisi ulang laporan -------<br>' . $this->name . ' => ' . $comment . '.<br>';
            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'hibah_id' => $id,
                    'status'  => $this->input->post('status', true),
                    'jenis'  => 'laporan',
                    'nama'  => $this->name,
                    'comment'  => $this->input->post('comment', true)
                ];
                $this->M_hibah->insert_log($log);
                $this->notifikasi->suksesEdit('');
                redirect('dpengabdian/Review/lp', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();
                redirect('dpengabdian/Review/lp', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('dpengabdian/Review/lp', 'refresh');
        }
    }

    public function nilai_proposal()
    {
        $hibahs = $this->M_hibah->nilai2();
        $params = array(
            'title'        => 'Nilai Proposal',
            'hibahs'    => $hibahs,
            'page'        => 'nilai_p'
        );
        $this->template($params);
    }

    public function perbaikan_nilai_p()
    {
        $cek = $this->M_hibah->koreksi_nilai();
        echo $cek;
    }

    public function cek_nilai_p()
    {
        $hibahs = $this->M_hibah->nilai2();
        echo json_encode($hibahs);
    }

    public function nilai_laporan()
    {
        $hibahs = $this->M_hibah->nilai2();
        $params = array(
            'title'        => 'Nilai Laporan',
            'hibahs'    => $hibahs,
            'page'        => 'nilai_l'
        );
        $this->template($params);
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
            if ($this->role == 'dpengabdian') {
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