<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Hki extends CI_Controller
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
        if (empty($this->login) && ($this->role != 'pengusul')) {
            redirect('Login', 'refresh');
        }
        $this->logout  = base_url('Login/logout');
        $this->u3		= $this->uri->segment(3);
        $this->u4		= $this->uri->segment(4);
        $this->u5		= $this->uri->segment(5);
        $this->u6		= $this->uri->segment(6);
        $this->load->model('M_Universal');
        $this->load->model('M_hki');
        $this->load->model('M_user');
        $this->load->model('M_jenis');
        $this->load->model('M_pencipta');
        $this->load->model('M_kontrol');
        $this->load->model('M_pejabat');
        $this->load->model('M_hibah');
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
        $jenis = $this->M_jenis->all();
        $hki = $this->M_pencipta->ciptaan();
        $hibahs = $this->M_hibah->selesai($this->id, 'hki', 5);
        $params = array(
            'title'	=> 'HKI',
            'jenises' => $jenis,
            'hki' => $hki,
            'hibahs' => $hibahs,
            'page'	=> 'luaran/hki');
        $this->template($params);
    }

    public function store()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'hibah_id',
                'label' => 'Penelitian/Pengabdian Terkait',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'jenis',
                'label' => 'Jenis',
                'rules' => 'required'
            ),
            array(
                'field' => 'rupa',
                'label' => 'Rupa',
                'rules' => 'required'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'

            ),
            array(
                'field' => 'nidn1',
                'label' => 'NIDN 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'nama1',
                'label' => 'Nama 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'kewarganegaraan1',
                'label' => 'Nama 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'alamat1',
                'label' => 'Alamat 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'status',
                'label' => 'Status',
                'rules' => 'required'
            )
        );

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['file']['size'] > 0) {
                $nama  = $this->input->post('nama1', true);
                $tahun	=	$this->input->post('tahun', true);
                $config['upload_path']		= './upload/hki/';
                $config['allowed_types']	= 'rar|zip';
                $config['max_size']         = 30000;
                $config['detect_mime']	  = true;
                $config['file_name'] = 'HKI_'.$nama.'_'.$tahun;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('file')) {
                    $file 			= $this->upload->data();
                    $data['dokumen']	= $file['file_name'];
                    $data['tahun']	=	$this->input->post('tahun', true);
                    $data['hibah_id']=	$this->input->post('hibah_id', true);
                    $data['jenis']	=	$this->input->post('jenis', true);
                    $data['rupa']	=	$this->input->post('rupa', true);
                    $data['judul']	=	$this->input->post('judul', true);
                    $data['status']	=	$this->input->post('status', true);
                    $data['date']   =   $this->tanggal();

                    if ($this->M_hki->insert($data)) {
                        for ($i=1; $i < 6; $i++) {
                            if (!empty($this->input->post('nama'.$i, true))) {
                            $item[] = [
                                'hki_id' => $this->db->insert_id(),
                                'nama'  => $this->input->post('nama'.$i, true),
                                'nidn'  => $this->input->post('nidn'.$i, true),
                                'alamat'  => $this->input->post('alamat'.$i, true),
                                'prodi'  => $this->input->post('prodi'.$i, true),
                                'kewarganegaraan'  => $this->input->post('kewarganegaraan'.$i, true)
                            ];} 
                        }
                        if ($this->M_pencipta->insert($item)) {}
                        
                        $this->notifikasi->suksesAdd();

                        $this->index();
                    } else {
                        $this->notifikasi->gagalAdd();

                        $this->index();
                    }
                    
                } else {
                    $this->notifikasi->gagalAdd('file gagal upload');

                    $this->index();
                }
            } else {
                $this->notifikasi->gagalAdd('file kosong');

                $this->index();
            }

        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function update()
    {
        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'jenis',
                'label' => 'Jenis',
                'rules' => 'required'
            ),
            array(
                'field' => 'rupa',
                'label' => 'Rupa',
                'rules' => 'required'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'nomor_pendaftaran',
                'label' => 'No Pendafataran',
                'rules' => 'required'
            ),
            array(
                'field' => 'nomor_hki',
                'label' => 'No HKI',
                'rules' => 'required'
            ),
            array(
                'field' => 'keterangan',
                'label' => 'Keterangan',
                'rules' => 'required'
            ),
            array(
                'field' => 'nidn1',
                'label' => 'NIDN 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'nama1',
                'label' => 'Nama 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'kewarganegaraan1',
                'label' => 'Kewarganegaraan 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'alamat1',
                'label' => 'Alamat 1',
                'rules' => 'required'
            ),
            array(
                'field' => 'status',
                'label' => 'Status',
                'rules' => 'required'
            )
        );
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $nama  = $this->input->post('nama1', true);
            $tahun	=	$this->input->post('tahun', true);
            $id   =  $this->input->post('id', true);
            $file_sebelumnya = $this->M_hki->getOne($id);
            $data['sertifikat'] = $file_sebelumnya->sertifikat;

            if ($_FILES['file']['size'] > 0) {
                $config['upload_path']		= './upload/hki/';
                $config['allowed_types']	= 'pdf';
                $config['max_size']         = 5000;
                $config['detect_mime']	  = true;
                $config['file_name'] = 'HKI_'.$nama.'_'.$tahun;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('file')) {
                    $file 			= $this->upload->data();
                    $data['sertifikat']	= $file['file_name'];
                    @unlink('./upload/hki/'.$fileSblumnya->sertifikat);
                    
                } else {
                    $this->notifikasi->gagalAdd('file gagal upload');

                    $this->index();
                }
            }
                    $data['tahun']	=	$this->input->post('tahun', true);
                    $data['hibah_id']=	$this->input->post('hibah_id', true);
                    $data['jenis']	=	$this->input->post('jenis', true);
                    $data['rupa']	=	$this->input->post('rupa', true);
                    $data['judul']	=	$this->input->post('judul', true);
                    $data['status']	=	$this->input->post('status', true);
                    $data['verifikasi']	=	0;
                    $data['nomor_pendaftaran']	=	$this->input->post('nomor_pendaftaran', true);
                    $data['nomor_hki']	=	$this->input->post('nomor_hki', true);
                    $data['keterangan']	=	$this->input->post('keterangan', true);

                    if ($this->M_hki->update($data, $id)) {
                        $i =1;  
                        foreach ($this->M_pencipta->pencipta($id) as $pencipta){
                            $item[] = [
                                'hki_id' => $id,
                                'nama'  => $this->input->post('nama'.$i, true),
                                'nidn'  => $this->input->post('nidn'.$i, true),
                                'alamat'  => $this->input->post('alamat'.$i, true),
                                'prodi'  => $this->input->post('prodi'.$i, true),
                                'kewarganegaraan'  => $this->input->post('kewarganegaraan'.$i, true)
                            ];
                        $i++;}
                        $this->M_pencipta->delete($id);
                        $this->M_pencipta->insert($item);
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

    public function delete()
    {
        $id = $this->input->get("id", true);
        $file_sebelumnya = $this->M_hki->getOne($id);
        @unlink('./upload/hki/'.$file_sebelumnya->sertifikat);
        @unlink('./upload/hki/'.$file_sebelumnya->dokumen);

        $delete = $this->M_hki->delete($id);
        $this->M_pencipta->delete($id);
        ($delete) ? $this->notifikasi->suksesHapus() : $this->notifikasi->gagalHapus();
        $this->index();
    }

    public function download()
    {
        $nama_file = $this->input->get('file', true);
        if ($nama_file == ''){
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/hki/'.$nama_file)) {
            force_download('./upload/hki/'.$nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:'.$_SERVER['HTTP_REFERER']);
        }
    }

    public function pernyataan()
    {
        $id = $this->input->get('id', true);
        $pencipta = $this->M_pencipta->pencipta($id);
        $hki = $this->M_hki->hki($id);
        $params = array(
            'title'	    => 'Pernyataan',
            'penciptas' => $pencipta,
            'hki'       => $hki,
            'page'	    => 'penelitian/pu');
        require_once APPPATH.'../application/third_party/vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->AddPage("P","","","","","20","20","20","20","","","","","","","","","","","","A4");
        $data = $this->load->view('luaran/pernyataan', $params, TRUE);
        $mpdf->WriteHTML($data);
        $mpdf->Output();
    }

    public function pengalihan()
    {
        $id = $this->input->get('id', true);
        $pencipta = $this->M_pencipta->pencipta($id);
        $hki = $this->M_hki->hki($id);
        $params = array(
            'title'	    => 'Pengalihan',
            'penciptas' => $pencipta,
            'hki'       => $hki,
            'page'	    => 'penelitian/pu');
        require_once APPPATH.'../application/third_party/vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->AddPage("P","","","","","30","30","30","30","","","","","","","","","","","","A4");
        $data = $this->load->view('luaran/pengalihan', $params, TRUE);
        $mpdf->WriteHTML($data);
        $mpdf->Output();
    }

    public function tanggal()
    {
        $tanggal = '';
        date_default_timezone_set('Asia/Jakarta');
        switch (date('M')){
            case 'Jan':
                $tanggal = date('d').' Januari '.date('Y');
                break;
            case 'Feb':
                $tanggal = date('d').' Februari '.date('Y');
                break;
            case 'Mar':
                $tanggal = date('d').' Maret '.date('Y');
                break;
            case 'Apr':
                $tanggal = date('d').' April '.date('Y');
                break;
            case 'May':
                $tanggal = date('d').' Mei '.date('Y');
                break;
            case 'Jun':
                $tanggal = date('d').' Juni '.date('Y');
                break;
            case 'Jul':
                $tanggal = date('d').' Juli '.date('Y');
                break;
            case 'Aug':
                $tanggal = date('d').' Agustus '.date('Y');
                break;
            case 'Sep':
                $tanggal = date('d').' September '.date('Y');
                break;
            case 'Oct':
                $tanggal = date('d').' Oktober '.date('Y');
                break;
            case 'Nov':
                $tanggal = date('d').' November '.date('Y');
                break;
            case 'Dec':
                $tanggal = date('d').' Desember '.date('Y');
                break;
            default:
                $tanggal = date('M Y');
                break;
        }
        return $tanggal;
    }

    public function template($params = array())
    {
        if (count( (array)$params) > 0) {
            if ($this->role == 'pengusul') {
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