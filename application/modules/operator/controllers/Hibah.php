<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Hibah extends CI_Controller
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
        $this->load->model('M_user');
        $this->load->model('M_anggota');
        $this->load->model('M_tahun');
        $this->load->model('M_status');
        $this->load->model('M_kontrol');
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
        $semester = $this->input->get('tahun', true);

        if ($semester == '') {
            $semester = $this->M_tahun->latestYear();
        }

        $params = array(
            'title'    => 'Hibah',
            'page'    => 'hibah/hibah',
            'tahuns' => array_reverse($this->M_tahun->all()),
            'semester' => $semester
        );
        $this->template($params);
    }

    

    public function test_data()
    {
        $list = $this->M_hibah->get_datatables();
        echo json_encode($list);
    }

    public function data_hibah()
    {
        $status_list = [
            0 => "Status belum di isi",
            1 => "Draft",
            2 => "Submit",
            3 => "Accepted",
            5 => "Publish"
        ];

        $semester = $this->input->post('tahun', true);

        $tahun = null;

        if ($semester == 'semua') {
            $list = $this->M_hibah->get_datatables();
        } else {
            $list = $this->M_hibah->get_datatables(null, $semester);
            $tahun = $semester;
        }

        $data = array();
        $no = $_POST['start'];
        foreach ($list as $all) {
            $row = array();
            $row[] = $this->M_user->ketua($all->user_id)->name;
            $row[] = $this->M_user->ketua($all->user_id)->nidn;
            $row[] = $this->M_user->ketua($all->user_id)->id_sinta;
            //$row[] = $all->name;
            $angg = '';
            if ($this->M_anggota->anggota($all->id) !== "") {
                foreach ($this->M_anggota->anggota($all->id) as $anggota) {
                    $angg  = $angg . ' ' . $this->M_user->anggota($anggota->user_id)->name . ', ';
                }
            }
            $row[] = $angg;
            $row[] = ($all->reviewer1_id != '') ? $this->M_user->reviewer($all->reviewer1_id)->name : '';
            $row[] = ($all->reviewer2_id != '') ? $this->M_user->reviewer($all->reviewer2_id)->name : '';
            $row[] = $all->tahun;
            $row[] = $all->judul;
            $row[] = (explode(";", $all->jurnal)) > 1 ? explode(";", $all->jurnal)[1] : '---';
            $row[] = $all->prodi;
            $row[] = 'Rp. ' . number_format($all->nominal);
            $row[] = $all->luaran;
            $row[] = $all->kontrak;
            $row[] = $all->keilmuan;
            $row[] = $all->nilai1;
            $row[] = $all->nilai2;
            $row[] = $all->nilai3;
            $row[] = $all->nilai4;
            $row[] = '<a href="' . base_url('operator/Hibah/download?file=' . $all->proposal . '&kategori=' . $all->kategori . '&jenis=proposal') . '" class="btn btn-info btn-rounded waves-effect waves-light">
            <i class="fa fa-file-word-o"></i></a>';
            $row[] = '<a href="' . base_url('operator/Hibah/download?file=' . $all->proposal_review1 . '&kategori=' . $all->kategori . '&jenis=proposal') . '" class="btn btn-info btn-rounded waves-effect waves-light">
            <i class="fa fa-file-word-o"></i></a>';
            $row[] = '<a href="' . base_url('operator/Hibah/download?file=' . $all->proposal_review2 . '&kategori=' . $all->kategori . '&jenis=proposal') . '" class="btn btn-info btn-rounded waves-effect waves-light">
            <i class="fa fa-file-word-o"></i></a>';
            $row[] = '<a href="' . base_url('operator/Hibah/download?file=' . $all->laporan . '&kategori=' . $all->kategori . '&jenis=laporan') . '" class="btn btn-info btn-rounded waves-effect waves-light">
            <i class="fa fa-file-word-o"></i></a>';
            $row[] = $all->kategori;
            $row[] = $all->lokasi;
            $row[] = $all->waktu;
            $row[] = $all->status_p;
            $row[] = $all->status_l;
            $row[] = $all->comment;
            // $row[] = ($all->nilai2 != null) ? 1 : 0;
            $row[] = $all->date_proposal;
            $row[] = $all->date_laporan;
            $row[] = $all->mahasiswa1;
            $row[] = $all->mahasiswa2;
            $row[] = $all->jurnal;
            $row[] = $all->judul_jurnal;
            $row[] = $all->url;
            $row[] = $status_list[$all->status];
            $row[] = $all->created_at;
            $row[] = $all->updated_at;
            $row[] = '<a href="' . base_url('operator/Hibah/edit?id=' . $all->id) . '" class="btn btn-warning btn-rounded waves-effect waves-light" >
                    <i class="fa fa-edit"></i></a>
                    <a href="' . base_url('operator/Hibah/delete?id=' . $all->id) . '" class="btn btn-danger btn-rounded waves-effect waves-light"
                    onclick="return confirm("Beneran nih mau hapus ' . $all->judul . ' ?")"><i class="fa fa-user-times"></i></a>';

            $data[] = $row;
        }

        $output = array(
            "draw" => (!isset($_POST['draw'])) ? 1 : $_POST['draw'],
            "recordsTotal" => $this->M_hibah->count_all(null, $tahun),
            "recordsFiltered" => $this->M_hibah->count_filtered(null, $tahun),
            "data" => $data,
        );
        echo json_encode($output);
    }

    public function edit()
    {
        $status = $this->M_status->all();
        $reviewer = $this->M_user->reviewers();
        $tahun = $this->M_tahun->all();
        $id = $this->input->get("id", true);
        $users = $this->M_user->anggotas();
        $data = $this->M_hibah->getOne($id);
        $params = array(
            'title'    => 'Edit Hibah',
            'statuss' => $status,
            'reviewers' => $reviewer,
            'tahuns' => $tahun,
            'data' => $data,
            'anggotas' => $users,
            'page'    => 'hibah/edit'
        );
        $this->template($params);
    }


    public function update()
    {
        $id              =  $this->input->post('id', true);
        $file_sebelumnya = $this->M_hibah->getOne($id);
        $data['proposal'] = $file_sebelumnya->proposal;
        $data['proposal_review1'] = $file_sebelumnya->proposal_review1;
        $data['proposal_review2'] = $file_sebelumnya->proposal_review2;
        $data['laporan'] = $file_sebelumnya->laporan;

        if ($_FILES['proposal']['size'] > 0) {
            $config['upload_path']        = './upload/' . $file_sebelumnya->kategori . '/proposal/';
            $config['allowed_types']    = 'docx|doc|rtf';
            $config['max_size']            = 5000;
            $config['detect_mime']      = true;
            $config['encrypt_name'] = true;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('proposal')) {
                $proposal             = $this->upload->data();
                $data['proposal']    = $proposal['file_name'];
                @unlink('./upload/' . $file_sebelumnya->kategori . '/proposal/' . $file_sebelumnya->proposal);
            }
        }

        if ($_FILES['proposal_review1']['size'] > 0) {
            $config['upload_path']        = './upload/' . $file_sebelumnya->kategori . '/proposal/';
            $config['allowed_types']    = 'docx|doc|rtf';
            $config['max_size']            = 5000;
            $config['detect_mime']      = true;
            $config['encrypt_name'] = true;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('proposal_review1')) {
                $proposal_review1             = $this->upload->data();
                $data['proposal_review1']    = $proposal_review1['file_name'];
                @unlink('./upload/' . $file_sebelumnya->kategori . '/proposal/' . $file_sebelumnya->proposal_review1);
            }
        }

        if ($_FILES['proposal_review2']['size'] > 0) {
            $config['upload_path']        = './upload/' . $file_sebelumnya->kategori . '/proposal/';
            $config['allowed_types']    = 'docx|doc|rtf';
            $config['max_size']            = 5000;
            $config['detect_mime']      = true;
            $config['encrypt_name'] = true;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('proposal_review2')) {
                $proposal_review2             = $this->upload->data();
                $data['proposal_review2']    = $proposal_review2['file_name'];
                @unlink('./upload/' . $file_sebelumnya->kategori . '/proposal/' . $file_sebelumnya->proposal_review2);
            }
        }

        if ($_FILES['laporan']['size'] > 0) {
            $config['upload_path']        = './upload/' . $file_sebelumnya->kategori . '/laporan/';
            $config['allowed_types']    = 'docx|doc|rtf';
            $config['max_size']            = 50000;
            $config['detect_mime']      = true;
            $config['encrypt_name'] = true;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('laporan')) {
                $laporan             = $this->upload->data();
                $data['laporan']    = $laporan['file_name'];
                @unlink('./upload/' . $file_sebelumnya->kategori . '/laporan/' . $file_sebelumnya->laporan);
            }
        }

        $config_rules = array(
            array(
                'field' => 'tahun',
                'label' => 'Tahun',
                'rules' => 'required'
            ),
            array(
                'field' => 'ketua',
                'label' => 'Ketua',
                'rules' => 'required'
            ),
            array(
                'field' => 'anggotas[]',
                'label' => 'Anggota',
                'rules' => 'required'
            ),
            array(
                'field' => 'reviewer1',
                'label' => 'Reviewer 1',
                'rules' => ''
            ),
            array(
                'field' => 'reviewer2',
                'label' => 'Reviewer 2',
                'rules' => ''
            ),
            array(
                'field' => 'keilmuan',
                'label' => 'Keilmuan',
                'rules' => 'required'
            ),
            array(
                'field' => 'nominal',
                'label' => 'Nominal',
                'rules' => 'required|numeric'
            ),
            array(
                'field' => 'judul',
                'label' => 'Judul',
                'rules' => 'required'
            ),
            array(
                'field' => 'luaran',
                'label' => 'Luaran',
                'rules' => 'required'
            ),
            array(
                'field' => 'lokasi',
                'label' => 'Lokasi',
                'rules' => 'required'
            ),
            array(
                'field' => 'kontrak',
                'label' => 'Kontrak',
                'rules' => ''
            ),
            array(
                'field' => 'nilai1',
                'label' => 'Nilai 1',
                'rules' => ''
            ),
            array(
                'field' => 'nilai2',
                'label' => 'Nilai 2',
                'rules' => ''
            ),
            array(
                'field' => 'kategori',
                'label' => 'Kategori',
                'rules' => 'required'
            ),
            array(
                'field' => 'status_p',
                'label' => 'Status Proposal',
                'rules' => ''
            ),
            array(
                'field' => 'status_l',
                'label' => 'Status Laporan',
                'rules' => ''
            ),
            array(
                'field' => 'comment',
                'label' => 'Comment',
                'rules' => ''
            ),
            array(
                'field' => 'date_proposal',
                'label' => 'Date Proposal',
                'rules' => ''
            ),
            array(
                'field' => 'date_laporan',
                'label' => 'Date Laporan',
                'rules' => ''
            )
        );
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            $data['user_id']    =    $this->input->post('ketua', true);
            $data['prodi']        =    $this->M_user->ketua($this->input->post('ketua', true))->prodi;
            $data['kategori']    =    $this->input->post('kategori', true);
            $data['judul']        =    $this->input->post('judul', true);
            $data['reviewer1_id'] =    $this->input->post('reviewer1', true);
            $data['reviewer2_id'] =    $this->input->post('reviewer2', true);
            $data['tahun']        =    $this->input->post('tahun', true);
            $data['nominal']    =    $this->input->post('nominal', true);
            $data['keilmuan']    =    $this->input->post('keilmuan', true);
            $data['luaran']        =    $this->input->post('luaran', true);
            $data['lokasi']        =    $this->input->post('lokasi', true);
            $data['mahasiswa1']    =    $this->input->post('mahasiswa1', true);
            $data['mahasiswa2']    =    $this->input->post('mahasiswa2', true);
            $data['status_p']    =    $this->input->post('status_p', true);
            $data['status_l']    =    $this->input->post('status_l', true);
            $data['kontrak']    =    $this->input->post('kontrak', true);
            $data['nilai1']    =    $this->input->post('nilai1', true);
            $data['nilai2']    =    $this->input->post('nilai2', true);
            $data['nilai3']    =    $this->input->post('nilai3', true);
            $data['nilai4']    =    $this->input->post('nilai4', true);
            $data['comment']    =    $this->input->post('comment', true);
            $data['date_proposal']    =    $this->input->post('date_proposal', true);
            $data['date_laporan']    =    $this->input->post('date_laporan', true);

            if ($this->M_hibah->update($data, $id)) {
                $this->M_anggota->delete($id);
                $anggotas = $this->input->post('anggotas', true);
                foreach ($anggotas as $anggota) {
                    $item[] = [
                        'hibah_id' => $id,
                        'user_id'  => $anggota
                    ];
                }
                if ($this->M_anggota->insert($item)) {
                    $this->notifikasi->suksesEdit('dengan anggota');
                }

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
        $data = $this->M_hibah->getOne($id);
        $kategori = $data->kategori;
        unlink('./upload/' . $kategori . '/proposal/' . $data->proposal);
        unlink('./upload/' . $kategori . '/proposal/' . $data->proposal_review1);
        unlink('./upload/' . $kategori . '/proposal/' . $data->proposal_review2);
        unlink('./upload/' . $kategori . '/laporan/' . $data->laporan);
        $delete = $this->M_hibah->delete($id);
        ($delete) ? $this->notifikasi->suksesHapus() : $this->notifikasi->gagalHapus();
        $this->index();
    }

    public function download()
    {
        $nama_file = $this->input->get('file', true);
        $kategori = $this->input->get('kategori', true);
        $jenis = $this->input->get('jenis', true);
        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/' . $kategori . '/' . $jenis . '/' . $nama_file)) {
            force_download('./upload/' . $kategori . '/' . $jenis . '/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function export()
    {
        $semester = $this->input->get('tahun', true);

        if ($semester == '') {
            $semester = $this->M_tahun->latestYear();
        }

        $hasil = $this->M_hibah->export_sinta($semester);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'No',
            'sinta_id_ketua',
            'nama_ketua',
            'nidn_ketua',
            'afiliasi_ketua',
            'kd_pt_ketua',
            'judul',
            'nama_singkat_skema',
            'thn_pertama_usulan',
            'thn_usulan_kegiatan',
            'thn_pelaksanaan_kegiatan',
            'lama_kegiatan(tahun)',
            'bidang_fokus',
            'nama_skema',
            'status_usulan (hanya didanai)',
            'dana_disetujui',
            'afiliasi_sinta_id',
            'nama_institusi_penerima_dana',
            'target_tkt',
            'nama_program_hibah',
            'kategori_sumber_dana',
            'negara_sumber_dana',
            'sumber_dana',
            'sinta_id_member1',
            'nidn_member1',
            'nama_member1',
            'sinta_id_member2',
            'nidn_member_sinta2',
            'nama_member_sinta2',
            'sinta_id_member3',
            'nidn_member_sinta3',
            'nama_member_sinta3',
            'sinta_id_member4',
            'nidn_member_sinta4',
            'nama_member_sinta4',
            'sinta_id_member5',
            'nidn_member_sinta5',
            'nama_member_sinta5'
        ];

        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $column++;
        }

        if ($hasil) {
            foreach ($hasil as $index => $row) {
                $baris = $index + 2;
                $sheet->setCellValue('A' . $baris, $baris - 1);
                $sheet->setCellValue('B' . $baris, $this->M_user->ketua($row->user_id)->id_sinta);
                $sheet->setCellValue('C' . $baris, $this->M_user->ketua($row->user_id)->name);
                $sheet->setCellValue('D' . $baris, $this->M_user->ketua($row->user_id)->nidn);
                $sheet->setCellValue('E' . $baris, 'Politeknik Harapan Bersama');
                $sheet->setCellValue('F' . $baris, '');
                $sheet->setCellValue('G' . $baris, $row->judul);
                $sheet->setCellValue('H' . $baris, '');
                $sheet->setCellValue('I' . $baris, '');
                $sheet->setCellValue('J' . $baris, '');
                $sheet->setCellValue('K' . $baris, '');
                $sheet->setCellValue('L' . $baris, 1);
                $sheet->setCellValue('M' . $baris, $row->keilmuan);
                $sheet->setCellValue('N' . $baris, $row->kategori);
                $sheet->setCellValue('O' . $baris, 'didanai');
                $sheet->setCellValue('P' . $baris, $row->nominal);
                $sheet->setCellValue('Q' . $baris, '');
                $sheet->setCellValue('R' . $baris, 'Politeknik Harapan Bersama');
                $sheet->setCellValue('S' . $baris, '');
                $sheet->setCellValue('T' . $baris, 'DANA PADANAN');
                $sheet->setCellValue('U' . $baris, 'Institusi');
                $sheet->setCellValue('V' . $baris, 'ID');
                $sheet->setCellValue('W' . $baris, 'Pemerintah');

                $column = 'X';
                foreach ($this->M_anggota->anggota($row->id) as $anggota) {
                    $sheet->setCellValue($column . $baris, $this->M_user->anggota($anggota->user_id)->id_sinta);
                    $column++;
                    $sheet->setCellValue($column . $baris, $this->M_user->anggota($anggota->user_id)->nidn);
                    $column++;
                    $sheet->setCellValue($column . $baris, $this->M_user->anggota($anggota->user_id)->name);

                    if ($column = 'Z') {
                        $column = 'AA';
                    }
                }
            }
        }

        $filename = "upload research " . $semester . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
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
