<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Reviewer extends CI_Controller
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
        $this->kontak	= $this->session->userdata('log_in')['kontak'];
        $this->nidn	    = $this->session->userdata('log_in')['nidn'];
        $this->nipy	    = $this->session->userdata('log_in')['nipy'];
        if (empty($this->login) && ($this->role != 'reviewer')) {
            redirect('Login', 'refresh');
        }
        $this->logout  = base_url('Login/logout');
        $this->u3		= $this->uri->segment(3);
        $this->u4		= $this->uri->segment(4);
        $this->u5		= $this->uri->segment(5);
        $this->u6		= $this->uri->segment(6);
        $this->load->model('M_Universal');
        $this->load->model('M_hibah');
        $this->load->model('M_kontrol');
        $this->load->model('M_tahun');
        $this->load->model('M_user');
        $this->semester = $this->M_kontrol->all()->semester_aktif;
        $data = $this->M_Universal->getOne(array("id" => $this->id), "users");
        if (file_exists('upload/profil/'.$data->foto)) {
            $this->foto = base_url('upload/profil/'.$data->foto);
        } else {
            $this->foto = base_url('assets/adminto/assets/images/users/avatar-1.jpg');
        }
        $this->load->helper(array('file', 'resize'));
    }
    public function index()
    {
        $user = $this->M_Universal->getOne(array("id" => $this->id), "users");
        $tahun = $this->M_tahun->all();
        $semester = $this->M_hibah->jumlah_semester($this->semester);
        $sudah = $this->M_hibah->jumlah_sudah();
        $belum = $this->M_hibah->jumlah_belum();
        $total = $this->M_hibah->jumlah_review();
        $params = array(
            'title'	=> 'Dashboard',
            'semester' => $semester,
            'sudah' => $sudah,
            'belum' => $belum,
            'total' => $total,
            'user'=>  $user,
            'labels' => $tahun,
            'page'	=> 'dashbord');
        $this->template($params);
    }
    public function template($params = array())
    {
        if (count( (array)$params) > 0) {
            if ($this->role == 'reviewer') {
                $params['menu']	= 'menu/menu';
            } else {
                redirect('warning', 'refresh');
            }
            $this->load->view('template', $params);
        } else {
            redirect('warning', 'refresh');
        }
    }
    public function foto()
    {
        if(isset($_POST["image"])){
            $tempdir = "upload/profil/";
            if (!file_exists($tempdir))
            mkdir($tempdir);

            $data = $_POST["image"];
            $image_array_1 = explode(";", $data);
            $image_array_2 = explode(",", $image_array_1[1]);
            $data = base64_decode($image_array_2[1]);

            $imageName = $tempdir . time() . '.png';
            file_put_contents($imageName, $data);
            @unlink('./upload/profil/'.$this->M_Universal->getOne(array("id" => $this->id), "users")->foto);
            
            $dat['foto']	= time() . '.png';
            $this->M_user->update($dat, $this->id);

            echo '<img src="'.$imageName.'" class="img-thumbnail" />';
        }
    }

    public function update_profil()
    {
        $config_rules = array(
            array(
                'field' => 'nama',
                'label' => 'Nama',
                'rules' => 'required'
            ),
            array(
                'field' => 'kontak',
                'label' => 'Kontak',
                'rules' => 'required'
            ),
            array(
                'field' => 'nidn',
                'label' => 'NIDN',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'nipy',
                'label' => 'NIPY',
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
                    $data['name']	=	$this->input->post('nama', true);
                    $data['kontak']	=	$this->input->post('kontak', true);
                    $data['nidn']	=	$this->input->post('nidn', true);
                    $data['nipy']	=	$this->input->post('nipy', true);

                    if ($this->M_user->update($data)) {
                        
                        $this->notifikasi->suksesEdit();

                        redirect('reviewer/Reviewer', 'refresh');
                    } else {
                        $this->notifikasi->gagalEdit();

                        $this->index();
                    }

        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update_ttd()
    {
        $id = $this->id;
        if ($_FILES['scan_ttd']['size'] > 0) {
            $file_name = str_replace('.','','ttd_'.$id);
			$config['upload_path']        = './upload/profil/';
            $config['allowed_types']        = 'gif|jpg|jpeg|png';
            $config['file_name']            = $file_name;
            $config['overwrite']            = true;
            $config['max_size']             = 1024;
            $config['max_width']            = 4080;
            $config['max_height']           = 4080;
            
			$this->load->library('upload', $config);
			if ($this->upload->do_upload('scan_ttd')) {
				$data['ttd']    = $this->upload->data('file_name');
			} else {
                $this->notifikasi->gagalAdd($this->upload->display_errors());
                redirect('reviewer', 'refresh');
			}
		}

        if ($this->M_user->update($data, $id)) {
            $this->notifikasi->suksesEdit();
            redirect('reviewer', 'refresh');
        } else {
            $this->notifikasi->gagalEdit();
            redirect('reviewer', 'refresh');
        }
    }

    public function ubah_password()
    {
        $config_rules = array(
            array(
                'field' => 'password_lama',
                'label' => 'Password Lama',
                'rules' => 'required'
            ),
            array(
                'field' => 'password_baru',
                'label' => 'Password Baru',
                'rules' => 'required'
            ),
            array(
                'field' => 'kon_password_baru',
                'label' => 'Konfirmasi Password Baru',
                'rules' => 'required|matches[password_baru]'
            ),
            array(
                'field' => 'id',
                'label' => 'ID',
                'rules' => 'required'
            )
        );
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $user = $this->M_user->getOne();
            $pass_lama = $this->input->post('password_lama', true);
            if (password_verify($pass_lama, $user->password)){
                    $pass_baru = $this->input->post('password_baru', true);
                    $data['password']	=	password_hash($pass_baru, PASSWORD_BCRYPT);

                    if ($this->M_user->update($data)) {
                        
                        $this->notifikasi->suksesEdit();

                        redirect('reviewer/Reviewer', 'refresh');
                    } else {
                        $this->notifikasi->gagalEdit();

                        $this->index();
                    }
                } else {
                    $this->notifikasi->gagalEdit('password lama tidak sesuai');

                    $this->index();
                }

        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }
}
/* End of file Belakang.php */
/* Location: ./application/controllers/Belakang.php */