<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pengabdian extends CI_Controller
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
        if (empty($this->login) && ($this->role != 'administrasi')) {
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
        $this->load->model('M_kontrol');
        $this->semester = $this->M_kontrol->all()->semester_aktif;
        $data = $this->M_Universal->getOne(array("id" => $this->id), "users");
        if (file_exists('upload/profil/'.$data->foto)) {
            $this->foto = base_url('upload/profil/'.$data->foto);
        } else {
            $this->foto = base_url('assets/adminto/assets/images/users/avatar-1.jpg');
        }
        $this->load->helper(array('file', 'resize', 'download'));
    }
    public function index()
    {
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->usulanBaru2();
        $params = array(
            'title'	    => 'Usulan Baru',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'page'	    => 'pengabdian/ub');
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
            $data['reviewer1_id']	    =	$this->input->post('reviewer1', true);
            $id                         = $this->input->post('id', true);

            if ($this->M_hibah->update($data, $id)) {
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
            $data['reviewer2_id']	    = $this->input->post('reviewer2', true);
            $id                         = $this->input->post('id', true);

            if ($this->M_hibah->update($data, $id)) {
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
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->perbaikanUsulan2();
        $params = array(
            'title'	    => 'Perbaikan Usulan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'page'	    => 'pengabdian/pu');
        $this->template($params);
    }

    public function download()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == ''){
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/pengabdian/proposal/'.$nama_file)) {
            force_download('./upload/pengabdian/proposal/'.$nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
    }

    public function download2()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == ''){
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/pengabdian/laporan/'.$nama_file)) {
            force_download('./upload/pengabdian/laporan/'.$nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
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
            $data['kontrak']	    = $this->input->post('kontrak', true);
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

    public function upload()
    {
        // Load plugin PHPExcel nya
        include APPPATH.'third_party/PHPExcel.php';

        $config['upload_path'] = realpath('excel');
        $config['allowed_types'] = 'xlsx|xls|csv';
        $config['max_size'] = '10000';
        $config['encrypt_name'] = true;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload()) {

            //upload gagal
            $this->session->set_flashdata('notif', '<div class="alert alert-danger"><b>PROSES IMPORT GAGAL!</b> '.$this->upload->display_errors().'</div>');
            //redirect halaman
            redirect('administrasi/Pengabdian/pu');

        } else {

            $data_upload = $this->upload->data();

            $excelreader     = new PHPExcel_Reader_Excel2007();
            $loadexcel         = $excelreader->load('excel/'.$data_upload['file_name']); // Load file yang telah diupload ke folder excel
            $sheet             = $loadexcel->getActiveSheet()->toArray(null, true, true ,true);

            $data = array();

            $numrow = 1;
            foreach($sheet as $row){
                            if($numrow > 1){
                                array_push($data, array(
                                    'judul' => $row['B'],
                                    'kontrak'  => $row['J']
                                ));
                    }
                $numrow++;
            }
            $this->db->update_batch('hibahs', $data, 'judul');
            //delete file from server
            unlink(realpath('excel/'.$data_upload['file_name']));

            //upload success
            $this->session->set_flashdata('notif', '<div class="alert alert-success"><b>PROSES IMPORT BERHASIL!</b> Data berhasil diimport!</div>');
            //redirect halaman
            redirect('administrasi/Pengabdian/pu');

        }

    }

    public function lp()
    {
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->laporanPendahuluan2();
        $params = array(
            'title'	    => 'Laporan Pendahuluan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'page'	    => 'pengabdian/lp');
        $this->template($params);
    }

    public function pl()
    {
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->perbaikanLaporan2();
        $params = array(
            'title'	    => 'Perbaikan Laporan',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'page'	    => 'pengabdian/pl');
        $this->template($params);
    }

    public function template($params = array())
    {
        if (count( (array)$params) > 0) {
            if ($this->role == 'administrasi') {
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
/* End of file Belakang.php */
/* Location: ./application/controllers/Belakang.php */
