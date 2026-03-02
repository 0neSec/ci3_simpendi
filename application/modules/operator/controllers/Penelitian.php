<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Penelitian extends CI_Controller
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
        $this->load->model('M_tahun');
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
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->usulanBaru();
        $tahuns = $this->M_tahun->all();
        $params = array(
            'semester'     => $this->semester,
            'title'        => 'Usulan Baru',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/ub'
        );
        $this->template($params);
    }

    public function penelitian_tahun()
    {
        $tahun = $this->input->get("tahun", true);
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->usulanBaruTahun($tahun);
        $tahuns = $this->M_tahun->all();
        $params = array(
            'semester'     => $tahun,
            'title'        => 'Usulan Baru',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/ub'
        );
        $this->template($params);
    }

    public function set_reviewer1()
    {
        $config_rules = array(
            array(
                'field' => 'reviewer1',
                'label' => 'Reviewer 1',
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
            $data['reviewer1_id']        =    $this->input->post('reviewer1', true);
            $id                         = $this->input->post('id', true);

            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'nama'  => 'Operator'
                ];
                $this->M_hibah->update_log($log, $id, 1);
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

    public function set_reviewer2()
    {
        $config_rules = array(
            array(
                'field' => 'reviewer2',
                'label' => 'Reviewer 2',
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
            $data['reviewer2_id']        = $this->input->post('reviewer2', true);
            $id                         = $this->input->post('id', true);

            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'nama'  => 'Operator'
                ];
                $this->M_hibah->update_log($log, $id, 1);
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

    public function pu()
    {
        $tahuns = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->perbaikanUsulan();
        $params = array(
            'semester' => $this->semester,
            'title'        => 'Perbaikan Usulan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/pu'
        );
        $this->template($params);
    }

    public function pu_tahun()
    {
        $tahun = $this->input->get("tahun", true);
        $tahuns = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->perbaikanUsulanTahun($tahun);
        $params = array(
            'semester' => $tahun,
            'title'        => 'Perbaikan Usulan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/pu'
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
        if (file_exists('upload/penelitian/proposal/' . $nama_file)) {
            force_download('./upload/penelitian/proposal/' . $nama_file, NULL);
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
        if (file_exists('upload/penelitian/laporan/' . $nama_file)) {
            force_download('./upload/penelitian/laporan/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function set_kontrak()
    {
        $config_rules = array(
            array(
                'field' => 'kontrak',
                'label' => 'kontrak',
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
            $data['kontrak']        = $this->input->post('kontrak', true);
            $id                         = $this->input->post('id', true);

            if ($this->M_hibah->update($data, $id)) {
                $this->notifikasi->suksesEdit();

                $this->pu();
            } else {
                $this->notifikasi->gagalEdit();

                $this->pu();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->pu();
        }
    }

    public function lp()
    {
        $tahuns = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->laporanPendahuluan();
        $params = array(
            'semester' => $this->semester,
            'title'        => 'Laporan Pendahuluan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/lp'
        );
        $this->template($params);
    }

    public function lp_tahun()
    {
        $tahun = $this->input->get("tahun", true);
        $tahuns = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->laporanPendahuluanTahun($tahun);
        $params = array(
            'semester' => $tahun,
            'title'        => 'Laporan Pendahuluan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/lp'
        );
        $this->template($params);
    }

    public function pl()
    {
        $tahuns = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->perbaikanLaporan();
        $params = array(
            'semester' => $this->semester,
            'title'        => 'Perbaikan Laporan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/pl'
        );
        $this->template($params);
    }

    public function pl_tahun()
    {
        $tahun = $this->input->get("tahun", true);
        $tahuns = $this->M_tahun->all();
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->perbaikanLaporanTahun($tahun);
        $params = array(
            'semester' => $tahun,
            'title'        => 'Perbaikan Laporan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'tahuns'    => array_reverse($tahuns),
            'page'        => 'penelitian/pl'
        );
        $this->template($params);
    }
     public function nilai_proposal()
    {
        $hibahs = $this->M_hibah->nilai2();
        $params = array(
            'title'        => 'Nilai Proposal',
            'hibahs'    => $hibahs,
            'page'        => 'penelitian/nilai_p'
        );
        $this->template($params);
    }

    public function nilai_laporan()
    {
        $hibahs = $this->M_hibah->nilai2();
        $params = array(
            'title'        => 'Nilai Laporan',
            'hibahs'    => $hibahs,
            'page'        => 'penelitian/nilai_l'
        );
        $this->template($params);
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
