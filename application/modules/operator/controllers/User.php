<?php
defined('BASEPATH') or exit('No direct script access allowed');
class User extends CI_Controller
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
        $this->load->model('M_user');
        $this->load->model('M_prodi');
        $this->load->model('M_kontrol');
        $this->load->model('M_hibah');
        $this->load->model('M_anggota');
        $this->load->model('M_tahun');
        $this->load->model('M_jurnal');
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
        $data = $this->M_user->all();
        $prodi = $this->M_prodi->all();
        $params = array(
            'title'    => 'User',
            'datas' => $data,
            'prodis' => $prodi,
            'page'    => 'user/user'
        );
        $this->template($params);
    }

    public function rekap()
    {
        $pengusul = $this->M_user->role('pengusul');
        $filter_tahun = $this->input->get('tahun');
        $params = array(
            'title'    => 'Rekap',
            'datas' => $pengusul,
            'filter' => $filter_tahun,
            'page'    => 'user/rekap'
        );
        $this->template($params);
    }

    public function store()
    {
        $config_rules = array(
            array(
                'field' => 'nama',
                'label' => 'Nama',
                'rules' => 'required|min_length[6]'
            ),
            array(
                'field' => 'username',
                'label' => 'Username',
                'rules' => 'required|min_length[4]'
            ),
            array(
                'field' => 'nipy',
                'label' => 'NIPY',
                'rules' => 'required'
            ),
            array(
                'field' => 'nidn',
                'label' => 'NIDN',
                'rules' => 'required'
            ),
            array(
                'field' => 'disiplin_ilmu',
                'label' => 'Disiplin Ilmu',
                'rules' => 'required'
            ),
            array(
                'field' => 'pangkat_golongan',
                'label' => 'Pangkat Golongan',
                'rules' => 'required'
            ),
            array(
                'field' => 'jabatan_fungsional',
                'label' => 'Jabatan Fungsional',
                'rules' => 'required'
            ),
            array(
                'field' => 'jabatan_struktural',
                'label' => 'Jabatan Struktural',
                'rules' => 'required'
            ),
            array(
                'field' => 'kontak',
                'label' => 'Kontak',
                'rules' => 'required'
            ),
            array(
                'field' => 'username',
                'label' => 'Username',
                'rules' => 'required|min_length[6]'
            ),
            array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'required|min_length[6]'
            ),
            array(
                'field' => 'password2',
                'label' => 'Confirm Password',
                'rules' => 'required|matches[password]'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['name']        =    $this->input->post('nama', true);
            $data['username']    =    $this->input->post('username', true);
            $data['role']        =    $this->input->post('role', true);
            $data['prodi']        =    $this->input->post('prodi', true);
            $data['nidn']        =    $this->input->post('nidn', true);
            $data['nipy']        =    $this->input->post('nipy', true);
            $data['disiplin_ilmu']            =    $this->input->post('disiplin_ilmu', true);
            $data['pangkat_golongan']        =    $this->input->post('pangkat_golongan', true);
            $data['jabatan_fungsional']        =    $this->input->post('jabatan_fungsional', true);
            $data['jabatan_struktural']        =    $this->input->post('jabatan_struktural', true);
            $data['kontak']                    =    $this->input->post('kontak', true);
            $pass                           =    $this->input->post('password', true);
            $data['password']                =   password_hash($pass, PASSWORD_BCRYPT);

            if ($this->M_user->insert($data)) {
                $this->notifikasi->suksesAdd();

                $this->index();
            } else {
                $this->notifikasi->gagalAdd();

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update()
    {
        $id = $this->input->post('id', true);
        if ($this->input->post('password', true) != null) {
            $config_rules = array(
                array(
                    'field' => 'nama',
                    'label' => 'Nama',
                    'rules' => 'required|min_length[4]'
                ),
                array(
                    'field' => 'username',
                    'label' => 'Username',
                    'rules' => 'required|min_length[4]'
                ),
                array(
                    'field' => 'nipy',
                    'label' => 'NIPY',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'nidn',
                    'label' => 'NIDN',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'disiplin_ilmu',
                    'label' => 'Disiplin Ilmu',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'pangkat_golongan',
                    'label' => 'Pangkat Golongan',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'jabatan_fungsional',
                    'label' => 'Jabatan Fungsional',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'jabatan_struktural',
                    'label' => 'Jabatan Struktural',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'kontak',
                    'label' => 'Kontak',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'password',
                    'label' => 'Password',
                    'rules' => 'required|min_length[6]'

                ),
                array(
                    'field' => 'password2',
                    'label' => 'Confirm Password',
                    'rules' => 'required|matches[password]'
                )
            );
            $this->form_validation->set_rules($config_rules);
            if ($this->form_validation->run() == true) {
                $data['name']        =    $this->input->post('nama', true);
                $data['username']    =    $this->input->post('username', true);
                $data['role']        =    $this->input->post('role', true);
                $data['prodi']        =    $this->input->post('prodi', true);
                $data['nidn']        =    $this->input->post('nidn', true);
                $data['nipy']        =    $this->input->post('nipy', true);
                $data['disiplin_ilmu']            =    $this->input->post('disiplin_ilmu', true);
                $data['pangkat_golongan']        =    $this->input->post('pangkat_golongan', true);
                $data['jabatan_fungsional']        =    $this->input->post('jabatan_fungsional', true);
                $data['jabatan_struktural']        =    $this->input->post('jabatan_struktural', true);
                $data['kontak']                    =    $this->input->post('kontak', true);
                $pass               =    $this->input->post('password', true);
                $data['password']    =   password_hash($pass, PASSWORD_BCRYPT);

                if ($this->M_user->update($data, $id)) {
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
        } else {
            $config_rules = array(
                array(
                    'field' => 'nama',
                    'label' => 'Nama',
                    'rules' => 'required|min_length[4]'
                ),
                array(
                    'field' => 'username',
                    'label' => 'Username',
                    'rules' => 'required|min_length[4]'
                ),
                array(
                    'field' => 'nipy',
                    'label' => 'NIPY',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'nidn',
                    'label' => 'NIDN',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'disiplin_ilmu',
                    'label' => 'Disiplin Ilmu',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'pangkat_golongan',
                    'label' => 'Pangkat Golongan',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'jabatan_fungsional',
                    'label' => 'Jabatan Fungsional',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'jabatan_struktural',
                    'label' => 'Jabatan Struktural',
                    'rules' => 'required'
                ),
                array(
                    'field' => 'kontak',
                    'label' => 'Kontak',
                    'rules' => 'required'
                )
            );
            $this->form_validation->set_rules($config_rules);
            if ($this->form_validation->run() == true) {
                $data['name']        =    $this->input->post('nama', true);
                $data['username']    =    $this->input->post('username', true);
                $data['role']        =    $this->input->post('role', true);
                $data['prodi']        =    $this->input->post('prodi', true);
                $data['nidn']        =    $this->input->post('nidn', true);
                $data['nipy']        =    $this->input->post('nipy', true);
                $data['disiplin_ilmu']            =    $this->input->post('disiplin_ilmu', true);
                $data['pangkat_golongan']        =    $this->input->post('pangkat_golongan', true);
                $data['jabatan_fungsional']        =    $this->input->post('jabatan_fungsional', true);
                $data['jabatan_struktural']        =    $this->input->post('jabatan_struktural', true);
                $data['kontak']                    =    $this->input->post('kontak', true);

                if ($this->M_user->update($data, $id)) {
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
    }

    public function delete()
    {
        $id = $this->input->get("id", true);
        $delete = $this->M_user->delete($id);
        ($delete) ? $this->notifikasi->suksesHapus() : $this->notifikasi->gagalHapus();
        $this->index();
    }

    public function upload()
    {
        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';

        $config['upload_path'] = realpath('excel');
        $config['allowed_types'] = 'xlsx|xls|csv';
        $config['max_size'] = '10000';
        $config['encrypt_name'] = true;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload()) {

            //upload gagal
            $this->session->set_flashdata('notif', '<div class="alert alert-danger"><b>PROSES IMPORT GAGAL!</b> ' . $this->upload->display_errors() . '</div>');
            //redirect halaman
            redirect('operator/user/');
        } else {

            $data_upload = $this->upload->data();

            $excelreader     = new PHPExcel_Reader_Excel2007();
            $loadexcel         = $excelreader->load('excel/' . $data_upload['file_name']); // Load file yang telah diupload ke folder excel
            $sheet             = $loadexcel->getActiveSheet()->toArray(null, true, true, true);

            $data = array();

            $numrow = 1;
            foreach ($sheet as $row) {
                if ($numrow > 1) {
                    array_push($data, array(
                        'name' => $row['A'],
                        'username'  => $row['B'],
                        'role'      => $row['C'],
                        'prodi'     => $row['D'],
                        'nipy'      => $row['E'],
                        'nidn'      => $row['F'],
                        'password'  => password_hash($row['G'], PASSWORD_BCRYPT),
                        'foto'      => 'default.jpg'
                    ));
                }
                $numrow++;
            }
            $this->db->insert_batch('users', $data);
            //delete file from server
            unlink(realpath('excel/' . $data_upload['file_name']));

            //upload success
            $this->session->set_flashdata('notif', '<div class="alert alert-success"><b>PROSES IMPORT BERHASIL!</b> Data berhasil diimport!</div>');
            //redirect halaman
            redirect('operator/user/');
        }
    }

    public function luaran_wajib()
    {
        $hibahs = $this->M_hibah->get_semester();
        $tahuns = $this->M_tahun->all();
        $params = array(
            'semester' => $this->semester,
            'title' => 'Rekapitulasi Luaran Wajib',
            'tahuns' => array_reverse($tahuns),
            'datas' => $hibahs,
            'page'  => 'user/luaran_wajib'
        );
        $this->template($params);
    }

    public function luaran_wajib_tahun()
    {
        $tahun = $this->input->get("tahun", true);
        $hibahs = $this->M_hibah->get_semester_tahun($tahun);
        $tahuns = $this->M_tahun->all();
        $params = array(
            'semester' => $tahun,
            'title' => 'Rekapitulasi Luaran Wajib',
            'tahuns' => array_reverse($tahuns),
            'datas' => $hibahs,
            'page'  => 'user/luaran_wajib'
        );
        $this->template($params);
    }

    public function download()
    {
        force_download('./excel/template.xlsx', NULL);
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
