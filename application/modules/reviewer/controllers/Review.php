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
        if (empty($this->login) && ($this->role != 'reviewer')) {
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
        $this->load->model('M_penilaian2');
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
        $hibahs = $this->M_hibah->usulanBaru();
        $perbaikan  = $this->M_hibah->perbaikanUsulan();
        $params = array(
            'title'     => 'Usulan Baru',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'perbaikan' => $perbaikan,
            'page'      => 'ub'
        );
        $this->template($params);
    }

    public function penilaian()
    {
        $config_rules = array(
            array('field' => 'comment', 'label' => 'Komentar', 'rules' => 'required'),
            array('field' => 'id', 'label' => 'ID', 'rules' => 'required')
        );

        if ($hibah->kategori == 'penelitian') {
            $config_rules = array_merge($config_rules, [
                ['field' => 'a', 'label' => 'a', 'rules' => 'required|less_than[5]'],
                ['field' => 'b', 'label' => 'b', 'rules' => 'required|less_than[5]'],
                ['field' => 'c', 'label' => 'c', 'rules' => 'required|less_than[5]'],
                ['field' => 'd', 'label' => 'd', 'rules' => 'required|less_than[5]'],
                ['field' => 'e', 'label' => 'e', 'rules' => 'required|less_than[5]'],
                ['field' => 'f', 'label' => 'f', 'rules' => 'required|less_than[5]'],
                ['field' => 'g', 'label' => 'g', 'rules' => 'required|less_than[5]'],
                ['field' => 'h', 'label' => 'h', 'rules' => 'required|less_than[5]'],
                ['field' => 'i', 'label' => 'i', 'rules' => 'required|less_than[5]'],
                ['field' => 'j', 'label' => 'j', 'rules' => 'required|less_than[5]'],
                ['field' => 'l', 'label' => 'l', 'rules' => 'required|less_than[5]'],
                ['field' => 'm', 'label' => 'm', 'rules' => 'required|less_than[5]'],
            ]);
            if ($hibah->jenis_penilaian == 'terapan') {
                $config_rules[] = ['field' => 'k', 'label' => 'k', 'rules' => 'required|less_than[5]'];
            }
        }

        if ($hibah->kategori == 'pengabdian') {
            $jenis = strtolower($hibah->jenis_pengabdian);

            $rekam_jejak = [
                ['field' => 'rj1', 'label' => 'Rekam Jejak Jurnal', 'rules' => 'required|less_than[5]'],
                ['field' => 'rj2', 'label' => 'Rekam Jejak Prosiding', 'rules' => 'required|less_than[5]'],
                ['field' => 'rj3', 'label' => 'Rekam Jejak KI', 'rules' => 'required|less_than[5]']
            ];

            if ($jenis == 'pw') {
                $fields = range('a', 'x');

            } elseif ($jenis == 'pkm') {
                $fields = range('a', 'q');

            } elseif ($jenis == 'pmp') {
                $fields = range('a', 'q');

            } elseif ($jenis == 'pdb') {
                $fields = range('a', 'w');
            } else {
                $fields = []; 
            }

            foreach ($fields as $f) {
                $config_rules[] = ['field' => $f, 'label' => strtoupper($f), 'rules' => 'required|less_than[5]'];
            }

            $config_rules = array_merge($config_rules, $rekam_jejak);
        }

        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['proposal']['size'] > 0) {
                $id    = $this->input->post('id', true);
                $hibah = $this->M_hibah->getOne($id);
                $config['upload_path']        = './upload/' . $hibah->kategori . '/proposal/';
                $config['allowed_types']    = 'doc|docx|rtf';
                $config['max_size']         = 5000;
                $config['detect_mime']      = true;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('proposal')) {
                    $proposal      = $this->upload->data();
                    $comment = $this->input->post('comment', true);

                    if ($hibah->kategori == 'pengabdian') {
                        $jenis = strtolower($hibah->jenis_pengabdian);
                        if ($jenis == 'pw') {
                            $fields = array_merge(range('a', 'x'), ['rj1', 'rj2', 'rj3']);
                        } elseif ($jenis == 'pkm' || $jenis == 'pmp') {
                            $fields = array_merge(range('a', 'q'), ['rj1', 'rj2', 'rj3']);
                        } elseif ($jenis == 'pdb') {
                            $fields = array_merge(range('a', 'w'), ['rj1', 'rj2', 'rj3']);
                        } else {
                            $fields = [];
                        }
                        $nilai_input = [];
                        foreach ($fields as $f) {
                            $nilai_input[$f] = $this->input->post($f, true);
                        }
                        extract($nilai_input);
                    } else {
                        $a = $this->input->post('a', true);
                        $b = $this->input->post('b', true);
                        $c = $this->input->post('c', true);
                        $d = $this->input->post('d', true);
                        $e = $this->input->post('e', true);
                        $f = $this->input->post('f', true);
                        $g = $this->input->post('g', true);
                        $h = $this->input->post('h', true);
                        $i = $this->input->post('i', true);
                        $j = $this->input->post('j', true);
                        $k = $this->input->post('k', true);
                        $l = $this->input->post('l', true);
                        $m = $this->input->post('m', true);
                    }
                    $total = 0.0;
                    if ($hibah->kategori == 'pengabdian') {
                        $jenis = strtolower($hibah->jenis_pengabdian);
                        $skor_total = 0;

                        if ($jenis == 'pw') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];
                            $rekam_jejak_total = 
                                ($map_jurnal[$rj1] ?? 0) + 
                                ($map_prosiding[$rj2] ?? 0) + 
                                ($map_ki[$rj3] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10]; 
                            $map_partisipasi = [1=>0,2=>1,3=>5];
                            $map_tim = [1=>0,2=>1,3=>3,4=>5];
                            $map_ipteks = [1=>0,2=>2,3=>5,4=>10];
                            $map_impl = [1=>0,2=>1,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>2,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>10];
                            $map_kontribusi = [1=>0,2=>3,3=>5,4=>10];
                            $map_kewilayahan = [1=>0,2=>1,3=>2,4=>5];
                            $map_rencana = [1=>0,2=>3,3=>5,4=>10];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>2,3=>5];
                            $map_ki_luaran = [1=>0,2=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total += $map_4[$a] ?? 0;
                            $skor_total += $map_4[$b] ?? 0;
                            $skor_total += $map_4[$c] ?? 0;
                            $skor_total += $map_4[$d] ?? 0;
                            $skor_total += $map_4[$e] ?? 0;
                            $skor_total += $map_4[$f] ?? 0;
                            $skor_total += $map_4[$g] ?? 0;
                            $skor_total += $map_4[$h] ?? 0;
                            $skor_total += $map_partisipasi[$i] ?? 0;
                            $skor_total += $map_tim[$j] ?? 0;
                            $skor_total += $map_ipteks[$k] ?? 0;
                            $skor_total += $map_impl[$l] ?? 0;
                            $skor_total += $map_target[$m] ?? 0;
                            $skor_total += $map_jadwal[$n] ?? 0;
                            $skor_total += $map_anggaran[$o] ?? 0;
                            $skor_total += $map_kontribusi[$p] ?? 0;
                            $skor_total += $map_kewilayahan[$q] ?? 0;
                            $skor_total += $map_rencana[$r] ?? 0;
                            $skor_total += $map_rencana[$s] ?? 0;
                            $skor_total += $map_artikel[$t] ?? 0;
                            $skor_total += $map_artikel[$u] ?? 0;
                            $skor_total += $map_media[$v] ?? 0;
                            $skor_total += $map_ki_luaran[$w] ?? 0;
                            $skor_total += $map_video[$x] ?? 0;

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 200) * 100;

                        } elseif ($jenis == 'pkm') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];
                            $rekam_jejak_total = 
                                ($map_jurnal[$rj1] ?? 0) + 
                                ($map_prosiding[$rj2] ?? 0) + 
                                ($map_ki[$rj3] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10];
                            $map_partisipasi = [1=>0,2=>3,3=>10];
                            $map_ipteks = [1=>0,2=>3,3=>5,4=>10];
                            $map_impl = [1=>0,2=>1,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>3,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>20];
                            $map_rencana = [1=>0,2=>1,3=>5];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>3,3=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total = 0;
                            $skor_total += $map_4[$a] ?? 0;
                            $skor_total += $map_4[$b] ?? 0;
                            $skor_total += $map_4[$c] ?? 0;
                            $skor_total += $map_4[$d] ?? 0;
                            $skor_total += $map_4[$e] ?? 0;
                            $skor_total += $map_4[$f] ?? 0;
                            $skor_total += $map_partisipasi[$g] ?? 0;
                            $skor_total += $map_4[$h] ?? 0;
                            $skor_total += $map_ipteks[$i] ?? 0;
                            $skor_total += $map_impl[$j] ?? 0;
                            $skor_total += $map_target[$k] ?? 0;
                            $skor_total += $map_jadwal[$l] ?? 0;
                            $skor_total += $map_anggaran[$m] ?? 0;
                            $skor_total += $map_rencana[$n] ?? 0;
                            $skor_total += $map_artikel[$o] ?? 0;
                            $skor_total += $map_media[$p] ?? 0;
                            $skor_total += $map_video[$q] ?? 0;

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 150) * 100; 

                        } elseif ($jenis == 'pmp') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];

                            $rekam_jejak_total = 
                                ($map_jurnal[$rj1] ?? 0) + 
                                ($map_prosiding[$rj2] ?? 0) + 
                                ($map_ki[$rj3] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10];
                            $map_partisipasi = [1=>0,2=>3,3=>10];
                            $map_ipteks = [1=>0,2=>3,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>3,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>20];
                            $map_rencana = [1=>0,2=>1,3=>5];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>3,3=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total = 0;
                            $skor_total += $map_4[$a] ?? 0;   
                            $skor_total += $map_4[$b] ?? 0;  
                            $skor_total += $map_4[$c] ?? 0;   
                            $skor_total += $map_4[$d] ?? 0;   
                            $skor_total += $map_4[$e] ?? 0;   
                            $skor_total += $map_4[$f] ?? 0;   
                            $skor_total += $map_partisipasi[$g] ?? 0;  
                            $skor_total += $map_4[$h] ?? 0;   
                            $skor_total += $map_ipteks[$i] ?? 0; 
                            $skor_total += $map_impl[$j] ?? 0;   
                            $skor_total += $map_target[$k] ?? 0; 
                            $skor_total += $map_jadwal[$l] ?? 0; 
                            $skor_total += $map_anggaran[$m] ?? 0; 
                            $skor_total += $map_rencana[$n] ?? 0; 
                            $skor_total += $map_artikel[$o] ?? 0; 
                            $skor_total += $map_media[$p] ?? 0; 
                            $skor_total += $map_video[$q] ?? 0; 

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 150) * 100;

                        } elseif ($jenis == 'pdb') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];
                            $rekam_jejak_total =
                                ($map_jurnal[$rj1] ?? 0) +
                                ($map_prosiding[$rj2] ?? 0) +
                                ($map_ki[$rj3] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10]; 
                            $map_partisipasi = [1=>0,2=>2,3=>10];
                            $map_tim = [1=>0,2=>1,3=>3,4=>5];
                            $map_ipteks = [1=>0,2=>2,3=>5,4=>10];
                            $map_impl = [1=>0,2=>1,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>2,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>10];
                            $map_kontribusi = [1=>0,2=>3,3=>5,4=>10];
                            $map_rencana = [1=>0,2=>3,3=>5,4=>10];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>2,3=>5];
                            $map_ki_luaran = [1=>0,2=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total  = ($map_4[$a] ?? 0);
                            $skor_total += ($map_4[$b] ?? 0);
                            $skor_total += ($map_4[$c] ?? 0);
                            $skor_total += ($map_4[$d] ?? 0);
                            $skor_total += ($map_4[$e] ?? 0);
                            $skor_total += ($map_4[$f] ?? 0);
                            $skor_total += ($map_4[$g] ?? 0);
                            $skor_total += ($map_4[$h] ?? 0);
                            $skor_total += ($map_partisipasi[$i] ?? 0);
                            $skor_total += ($map_tim[$j] ?? 0);
                            $skor_total += ($map_ipteks[$k] ?? 0);
                            $skor_total += ($map_impl[$l] ?? 0);
                            $skor_total += ($map_target[$m] ?? 0);
                            $skor_total += ($map_jadwal[$n] ?? 0);
                            $skor_total += ($map_anggaran[$o] ?? 0);
                            $skor_total += ($map_kontribusi[$p] ?? 0);
                            $skor_total += ($map_rencana[$q] ?? 0);
                            $skor_total += ($map_rencana[$r] ?? 0);
                            $skor_total += ($map_artikel[$s] ?? 0);
                            $skor_total += ($map_artikel[$t] ?? 0);
                            $skor_total += ($map_media[$u] ?? 0);
                            $skor_total += ($map_ki_luaran[$v] ?? 0);
                            $skor_total += ($map_video[$w] ?? 0);

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 200) * 100;
                        }
                    } else if ($hibah->kategori == 'penelitian') {

                        if ($hibah->jenis_penilaian == 'dasar_pdp') {
                            $total = ((3 * (float)$a) + (3 * (float)$b) + (2 * (float)$c) 
                                    + (15 * (float)$d) + (15 * (float)$e) + (12 * (float)$f) 
                                    + (15 * (float)$g) + (10 * (float)$h) + (5 * (float)$i) 
                                    + (10 * (float)$j) + (0 * (float)$k) + (5 * (float)$l) 
                                    + (5 * (float)$m)) / 100;

                        } else if ($hibah->jenis_penilaian == 'dasar_lain') {
                            $total = ((5 * (float)$a) + (5 * (float)$b) + (5 * (float)$c) 
                                    + (15 * (float)$d) + (10 * (float)$e) + (10 * (float)$f) 
                                    + (10 * (float)$g) + (10 * (float)$h) + (5 * (float)$i) 
                                    + (10 * (float)$j) + (0 * (float)$k) + (5 * (float)$l) 
                                    + (10 * (float)$m)) / 100;

                        } else if ($hibah->jenis_penilaian == 'terapan') {
                            $total = ((10 * (float)$a) + (10 * (float)$b) + (10 * (float)$c) 
                                    + (10 * (float)$d) + (10 * (float)$e) + (10 * (float)$f) 
                                    + (5 * (float)$g) + (5 * (float)$h) + (5 * (float)$i) 
                                    + (10 * (float)$j) + (5 * (float)$k) + (5 * (float)$l) 
                                    + (5 * (float)$m)) / 100;
                        }
                    }
                    $data = array();
                    $label_rev = '';
                    if ($hibah->reviewer1_id == $this->id) {
                        $label_rev = 'Reviewer 1';
                        $data['nilai1'] = $total;
                        $data['proposal_review1'] = $proposal['file_name'];
                        @unlink('./upload/' . $hibah->kategori . '/proposal/' . $fileSblumnya->proposal_review1);
                    } else if ($hibah->reviewer2_id == $this->id) {
                        $label_rev = 'Reviewer 2';
                        $data['nilai2'] = $total;
                        $data['proposal_review2'] = $proposal['file_name'];
                        @unlink('./upload/' . $hibah->kategori . '/proposal/' . $fileSblumnya->proposal_review2);
                    }
                    $data['comment'] = $hibah->comment . ' ' . $this->name . ' => ' . $comment . '.<br>';
                    if ($this->M_hibah->update($data, $id)) {
                        $this->notifikasi->suksesEdit('nilai telah berhasil diberikan');
                        $nilai = [
                            'hibah_id'    => $id,
                            'reviewer_id' => $this->id,
                        ];

                        if ($hibah->kategori == 'penelitian') {
                            $nilai = array_merge($nilai, [
                                'a' => $a, 'b' => $b, 'c' => $c, 'd' => $d, 'e' => $e,
                                'f' => $f, 'g' => $g, 'h' => $h, 'i' => $i, 'j' => $j,
                                'l' => $l, 'm' => $m
                            ]);

                            if ($hibah->jenis_penilaian == 'terapan') {
                                $nilai['k'] = $k;
                            } else {
                                $nilai['k'] = 0;
                            }
                        }

                        if ($hibah->kategori == 'pengabdian') {
                            $jenis = strtolower($hibah->jenis_pengabdian);

                            if ($jenis == 'pw') {
                                $fields = array_merge(range('a', 'x'), ['rj1', 'rj2', 'rj3']);
                            } elseif ($jenis == 'pkm' || $jenis == 'pmp') {
                                $fields = array_merge(range('a', 'q'), ['rj1', 'rj2', 'rj3']);
                            } elseif ($jenis == 'pdb') {
                                $fields = array_merge(range('a', 'w'), ['rj1', 'rj2', 'rj3']);
                            } else {
                                $fields = [];
                            }

                            foreach ($fields as $f) {
                                if (isset($$f)) { 
                                    $nilai[$f] = $$f;
                                }
                            }
                        }

                        $cek = $this->M_penilaian2->cek($id, $this->id);
                        if (!$cek) {
                            $log = [
                                'hibah_id' => $id,
                                'status'  => 1,
                                'jenis'  => 'proposal',
                                'nama'  => '('.$label_rev.') ',
                                'comment'  => $comment
                            ];
                            $this->M_hibah->insert_log($log);
                            $this->M_penilaian2->insert($nilai);
                        } else {
                            $this->M_penilaian2->update($nilai, $id, $this->id);
                        }
                        $this->index();
                    } else {
                        $this->notifikasi->gagalEdit();

                        $this->index();
                    }
                } else {
                    $this->notifikasi->gagalAdd('proposal gagal upload');

                    $this->index();
                }
            } else {
                $this->notifikasi->gagalAdd('proposal kosong');

                $this->index();
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());

            $this->index();
        }
    }

    public function hasil()
    {
        $config_rules = array(
            array('field' => 'comment', 'label' => 'Komentar', 'rules' => 'required'),
            array('field' => 'id', 'label' => 'ID', 'rules' => 'required')
        );

       if ($hibah->kategori == 'penelitian') {
            if ($hibah->jenis_penilaian == 'terapan') {
                $fields = ['a1', 'b1', 'c1', 'd1', 'e1', 'f1'];
            } else {
                $fields = ['a1', 'b1', 'c1', 'd1', 'e1'];
            }

            foreach ($fields as $f) {
                $config_rules[] = [
                    'field' => $f,
                    'label' => strtoupper($f),
                    'rules' => 'required|greater_than_equal_to[1]|less_than_equal_to[5]'
                ];
            }
        }

        if ($hibah->kategori == 'pengabdian') {
            $jenis = strtolower($hibah->jenis_pengabdian);

            $rekam_jejak = [
                ['field' => 'rj4', 'label' => 'Rekam Jejak Jurnal', 'rules' => 'required|less_than[5]'],
                ['field' => 'rj5', 'label' => 'Rekam Jejak Prosiding', 'rules' => 'required|less_than[5]'],
                ['field' => 'rj6', 'label' => 'Rekam Jejak KI', 'rules' => 'required|less_than[5]']
            ];

            if ($jenis == 'pw') {
                $fields = range('a1', 'x1');

            } elseif ($jenis == 'pkm') {
                $fields = range('a1', 'q1');

            } elseif ($jenis == 'pmp') {
                $fields = range('a1', 'q1');

            } elseif ($jenis == 'pdb') {
                $fields = range('a1', 'w1');
            } else {
                $fields = []; 
            }

            foreach ($fields as $f) {
                $config_rules[] = ['field' => $f, 'label' => strtoupper($f), 'rules' => 'required|less_than[5]'];
            }

            $config_rules = array_merge($config_rules, $rekam_jejak);
        }
        $this->form_validation->set_rules($config_rules);
        if ($this->form_validation->run() == true) {
            if ($_FILES['laporan']['size'] > 0) {
                $id    = $this->input->post('id', true);
                $hibah = $this->M_hibah->getOne($id);
                $config['upload_path']        = './upload/' . $hibah->kategori . '/laporan/';
                $config['allowed_types']    = 'doc|docx|rtf';
                $config['max_size']         = 50000;
                $config['detect_mime']      = true;
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('laporan')) {
                    $laporan         = $this->upload->data();
                    $comment = $this->input->post('comment', true);

                    if ($hibah->kategori == 'pengabdian') {
                        $jenis = strtolower($hibah->jenis_pengabdian);
                        if ($jenis == 'pw') {
                            $fields = array_merge(range('a1', 'x1'), ['rj4', 'rj5', 'rj6']);
                        } elseif ($jenis == 'pkm' || $jenis == 'pmp') {
                            $fields = array_merge(range('a1', 'q1'), ['rj4', 'rj5', 'rj6']);
                        } elseif ($jenis == 'pdb') {
                            $fields = array_merge(range('a1', 'w1'), ['rj4', 'rj5', 'rj6']);
                        } else {
                            $fields = [];
                        }
                        $nilai_input = [];
                        foreach ($fields as $f) {
                            $nilai_input[$f] = $this->input->post($f, true);
                        }
                        extract($nilai_input);
                    } else if ($hibah->kategori == 'penelitian') {
                        if ($hibah->jenis_penilaian == 'terapan') {
                            $fields = ['a1', 'b1', 'c1', 'd1', 'e1', 'f1'];
                        } else {
                            $fields = ['a1', 'b1', 'c1', 'd1', 'e1'];
                        }

                        foreach ($fields as $f) {
                            $$f = (float)$this->input->post($f, true);
                        }
                    }

                    $total = 0.0;
                    if ($hibah->kategori == 'pengabdian') {
                        $jenis = strtolower($hibah->jenis_pengabdian);
                        $skor_total = 0;

                        if ($jenis == 'pw') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];
                            $rekam_jejak_total = 
                                ($map_jurnal[$rj4] ?? 0) + 
                                ($map_prosiding[$rj5] ?? 0) + 
                                ($map_ki[$rj6] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10]; 
                            $map_partisipasi = [1=>0,2=>1,3=>5];
                            $map_tim = [1=>0,2=>1,3=>3,4=>5];
                            $map_ipteks = [1=>0,2=>2,3=>5,4=>10];
                            $map_impl = [1=>0,2=>1,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>2,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>10];
                            $map_kontribusi = [1=>0,2=>3,3=>5,4=>10];
                            $map_kewilayahan = [1=>0,2=>1,3=>2,4=>5];
                            $map_rencana = [1=>0,2=>3,3=>5,4=>10];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>2,3=>5];
                            $map_ki_luaran = [1=>0,2=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total += $map_4[$a1] ?? 0;
                            $skor_total += $map_4[$b1] ?? 0;
                            $skor_total += $map_4[$c1] ?? 0;
                            $skor_total += $map_4[$d1] ?? 0;
                            $skor_total += $map_4[$e1] ?? 0;
                            $skor_total += $map_4[$f1] ?? 0;
                            $skor_total += $map_4[$g1] ?? 0;
                            $skor_total += $map_4[$h1] ?? 0;
                            $skor_total += $map_partisipasi[$i1] ?? 0;
                            $skor_total += $map_tim[$j1] ?? 0;
                            $skor_total += $map_ipteks[$k1] ?? 0;
                            $skor_total += $map_impl[$l1] ?? 0;
                            $skor_total += $map_target[$m1] ?? 0;
                            $skor_total += $map_jadwal[$n1] ?? 0;
                            $skor_total += $map_anggaran[$o1] ?? 0;
                            $skor_total += $map_kontribusi[$p1] ?? 0;
                            $skor_total += $map_kewilayahan[$q1] ?? 0;
                            $skor_total += $map_rencana[$r1] ?? 0;
                            $skor_total += $map_rencana[$s1] ?? 0;
                            $skor_total += $map_artikel[$t1] ?? 0;
                            $skor_total += $map_artikel[$u1] ?? 0;
                            $skor_total += $map_media[$v1] ?? 0;
                            $skor_total += $map_ki_luaran[$w1] ?? 0;
                            $skor_total += $map_video[$x1] ?? 0;

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 200) * 100;

                        } elseif ($jenis == 'pkm') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];
                            $rekam_jejak_total = 
                                ($map_jurnal[$rj4] ?? 0) + 
                                ($map_prosiding[$rj5] ?? 0) + 
                                ($map_ki[$rj6] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10];
                            $map_partisipasi = [1=>0,2=>3,3=>10];
                            $map_ipteks = [1=>0,2=>3,3=>5,4=>10];
                            $map_impl = [1=>0,2=>1,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>3,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>20];
                            $map_rencana = [1=>0,2=>1,3=>5];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>3,3=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total = 0;
                            $skor_total += $map_4[$a1] ?? 0;
                            $skor_total += $map_4[$b1] ?? 0;
                            $skor_total += $map_4[$c1] ?? 0;
                            $skor_total += $map_4[$d1] ?? 0;
                            $skor_total += $map_4[$e1] ?? 0;
                            $skor_total += $map_4[$f1] ?? 0;
                            $skor_total += $map_partisipasi[$g1] ?? 0;
                            $skor_total += $map_4[$h1] ?? 0;
                            $skor_total += $map_ipteks[$i1] ?? 0;
                            $skor_total += $map_impl[$j1] ?? 0;
                            $skor_total += $map_target[$k1] ?? 0;
                            $skor_total += $map_jadwal[$l1] ?? 0;
                            $skor_total += $map_anggaran[$m1] ?? 0;
                            $skor_total += $map_rencana[$n1] ?? 0;
                            $skor_total += $map_artikel[$o1] ?? 0;
                            $skor_total += $map_media[$p1] ?? 0;
                            $skor_total += $map_video[$q1] ?? 0;

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 150) * 100; 

                        } elseif ($jenis == 'pmp') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];

                            $rekam_jejak_total = 
                                ($map_jurnal[$rj4] ?? 0) + 
                                ($map_prosiding[$rj5] ?? 0) + 
                                ($map_ki[$rj6] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10];
                            $map_partisipasi = [1=>0,2=>3,3=>10];
                            $map_ipteks = [1=>0,2=>3,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>3,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>20];
                            $map_rencana = [1=>0,2=>1,3=>5];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>3,3=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total = 0;
                            $skor_total += $map_4[$a1] ?? 0;   
                            $skor_total += $map_4[$b1] ?? 0;  
                            $skor_total += $map_4[$c1] ?? 0;   
                            $skor_total += $map_4[$d1] ?? 0;   
                            $skor_total += $map_4[$e1] ?? 0;   
                            $skor_total += $map_4[$f1] ?? 0;   
                            $skor_total += $map_partisipasi[$g1] ?? 0;  
                            $skor_total += $map_4[$h1] ?? 0;   
                            $skor_total += $map_ipteks[$i1] ?? 0; 
                            $skor_total += $map_impl[$j1] ?? 0;   
                            $skor_total += $map_target[$k1] ?? 0; 
                            $skor_total += $map_jadwal[$l1] ?? 0; 
                            $skor_total += $map_anggaran[$m1] ?? 0; 
                            $skor_total += $map_rencana[$n1] ?? 0; 
                            $skor_total += $map_artikel[$o1] ?? 0; 
                            $skor_total += $map_media[$p1] ?? 0; 
                            $skor_total += $map_video[$q1] ?? 0; 

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 150) * 100;

                        } elseif ($jenis == 'pdb') {
                            $map_jurnal = [1=>0, 2=>1, 3=>3, 4=>6];
                            $map_prosiding = [1=>0, 2=>1, 3=>2];
                            $map_ki = [1=>0, 2=>1, 3=>2];
                            $rekam_jejak_total =
                                ($map_jurnal[$rj4] ?? 0) +
                                ($map_prosiding[$rj5] ?? 0) +
                                ($map_ki[$rj6] ?? 0);

                            $map_4 = [1=>0,2=>2,3=>6,4=>10]; 
                            $map_partisipasi = [1=>0,2=>2,3=>10];
                            $map_tim = [1=>0,2=>1,3=>3,4=>5];
                            $map_ipteks = [1=>0,2=>2,3=>5,4=>10];
                            $map_impl = [1=>0,2=>1,3=>5,4=>10];
                            $map_target = [1=>0,2=>1,3=>2,4=>5];
                            $map_jadwal = [1=>0,2=>5];
                            $map_anggaran = [1=>0,2=>2,3=>10];
                            $map_kontribusi = [1=>0,2=>3,3=>5,4=>10];
                            $map_rencana = [1=>0,2=>3,3=>5,4=>10];
                            $map_artikel = [1=>0,2=>5];
                            $map_media = [1=>0,2=>2,3=>5];
                            $map_ki_luaran = [1=>0,2=>5];
                            $map_video = [1=>0,2=>5];

                            $skor_total  = ($map_4[$a1] ?? 0);
                            $skor_total += ($map_4[$b1] ?? 0);
                            $skor_total += ($map_4[$c1] ?? 0);
                            $skor_total += ($map_4[$d1] ?? 0);
                            $skor_total += ($map_4[$e1] ?? 0);
                            $skor_total += ($map_4[$f1] ?? 0);
                            $skor_total += ($map_4[$g1] ?? 0);
                            $skor_total += ($map_4[$h1] ?? 0);
                            $skor_total += ($map_partisipasi[$i1] ?? 0);
                            $skor_total += ($map_tim[$j1] ?? 0);
                            $skor_total += ($map_ipteks[$k1] ?? 0);
                            $skor_total += ($map_impl[$l1] ?? 0);
                            $skor_total += ($map_target[$m1] ?? 0);
                            $skor_total += ($map_jadwal[$n1] ?? 0);
                            $skor_total += ($map_anggaran[$o1] ?? 0);
                            $skor_total += ($map_kontribusi[$p1] ?? 0);
                            $skor_total += ($map_rencana[$q1] ?? 0);
                            $skor_total += ($map_rencana[$r1] ?? 0);
                            $skor_total += ($map_artikel[$s1] ?? 0);
                            $skor_total += ($map_artikel[$t1] ?? 0);
                            $skor_total += ($map_media[$u1] ?? 0);
                            $skor_total += ($map_ki_luaran[$v1] ?? 0);
                            $skor_total += ($map_video[$w1] ?? 0);

                            $total_semua = $rekam_jejak_total + $skor_total;
                            $total = ($total_semua / 200) * 100;
                        }
                    } else if ($hibah->kategori == 'penelitian') {
                        if ($hibah->jenis_penilaian == 'dasar_pdp' || $hibah->jenis_penilaian == 'dasar_lain') {
                            $total = (
                                (30 * (float)$a1) +
                                (15 * (float)$b1) +
                                (25 * (float)$c1) +
                                (20 * (float)$d1) +
                                (10 * (float)$e1)
                            ) / 100;
                        } else if ($hibah->jenis_penilaian == 'terapan') {
                            $total = (
                                (25 * (float)$a1) +
                                (20 * (float)$b1) +
                                (20 * (float)$c1) +
                                (15 * (float)$d1) +
                                (10 * (float)$e1) +
                                (10 * (float)$f1)
                            ) / 100;
                        }
                    }
                    $data = array();
                    $label_rev = '';
                    if ($hibah->reviewer1_id == $this->id) {
                        $label_rev = 'Reviewer 1';
                        $data['lap_reviewer1'] = $this->input->post('status', true);
                        $data['nilai3'] = $total;
                        $data['laporan_review1'] = $laporan['file_name'];
                        @unlink('./upload/' . $hibah->kategori . '/laporan/' . $hibah->laporan_review1);
                    } else if ($hibah->reviewer2_id == $this->id) {
                        $label_rev = 'Reviewer 2';
                        $data['lap_reviewer2'] = $this->input->post('status', true);
                        $data['nilai4'] = $total;
                        $data['laporan_review2'] = $laporan['file_name'];
                        @unlink('./upload/' . $hibah->kategori . '/laporan/' . $hibah->laporan_review2);
                    }
                    $data['comment'] = $hibah->comment . ' ' . $this->name . '  "Seminar Hasil" => ' . $comment . '.<br>';
                    if ($this->M_hibah->update($data, $id)) {
                        $this->notifikasi->suksesEdit('nilai telah berhasil diberikan');
                        $nilai = [
                            'hibah_id'    => $id,
                            'reviewer_id' => $this->id,
                        ];

                        if ($hibah->kategori == 'penelitian') {
                            if ($hibah->jenis_penilaian == 'terapan') {
                                $fields = ['a1', 'b1', 'c1', 'd1', 'e1', 'f1'];
                            } else { 
                                $fields = ['a1', 'b1', 'c1', 'd1', 'e1'];
                            }
                            foreach ($fields as $f) {
                                if (isset($$f)) {
                                    $nilai[$f] = $$f;
                                } else {
                                    $nilai[$f] = 0;
                                }
                            }
                            $nilai = array_merge([
                                'a1' => 0, 'b1' => 0, 'c1' => 0, 'd1' => 0, 'e1' => 0, 'f1' => 0
                            ], $nilai);
                        }


                        if ($hibah->kategori == 'pengabdian') {
                            $jenis = strtolower($hibah->jenis_pengabdian);

                            if ($jenis == 'pw') {
                                $fields = array_merge(range('a1', 'x1'), ['rj4', 'rj5', 'rj6']);
                            } elseif ($jenis == 'pkm' || $jenis == 'pmp') {
                                $fields = array_merge(range('a1', 'q1'), ['rj4', 'rj5', 'rj6']);
                            } elseif ($jenis == 'pdb') {
                                $fields = array_merge(range('a1', 'w1'), ['rj4', 'rj5', 'rj6']);
                            } else {
                                $fields = [];
                            }

                            foreach ($fields as $f) {
                                if (isset($$f)) { 
                                    $nilai[$f] = $$f;
                                }
                            }
                        }

                        $cek = $this->M_penilaian2->cek($id, $this->id);
                        if (!$cek) {
                            $log = [
                                'hibah_id' => $id,
                                'status'  => 4,
                                'jenis'  => 'laporan',
                                'nama'  => '('.$label_rev.') ',
                                'comment'  => $comment
                            ];
                            $this->M_hibah->insert_log($log);
                            $this->M_penilaian2->insert($nilai);
                        } else {
                            $log = [
                                'hibah_id' => $id,
                                'status'  => 4,
                                'jenis'  => 'laporan',
                                'nama'  => '('.$label_rev.') ',
                                'comment'  => $comment
                            ];
                            $this->M_hibah->insert_log($log);
                            $this->M_penilaian2->update($nilai, $id, $this->id);
                        }
                        redirect('reviewer/Review/laporan');
                    } else {
                        $this->notifikasi->gagalEdit();

                        redirect('reviewer/Review/laporan');
                    }

                } else {
                    $this->notifikasi->gagalAdd('laporan gagal upload');

                    redirect('reviewer/Review/laporan');
                }

            } else {
                $this->notifikasi->gagalAdd('laporan gagal upload');

                redirect('reviewer/Review/laporan');
            }

        } else {
            $this->notifikasi->valdasiError(validation_errors());

            redirect('reviewer/Review/laporan');
        }
    }

    public function perbaikan()
    {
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
            $id      = $this->input->post('id', true);
            $comment = $this->input->post('comment', true);
            $status = $this->input->post('status', true);
            $hibah   = $this->M_hibah->getOne($id);
            $label_rev = '';
            if ($hibah->reviewer1_id == $this->id) {
                $label_rev = 'Reviewer 1';
                $data['acc_reviewer1'] = $status;
            } else if ($hibah->reviewer2_id == $this->id) {
                $label_rev = 'Reviewer 2';
                $data['acc_reviewer2'] = $status;
            }
            if ($status == 1){
                $comment = $comment.' - ACC';
            }
            
            $data['comment'] = $hibah->comment . ' ------- Catatan Reviewer -------<br>' . $this->name . ' => ' . $comment . '.<br>';
            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'hibah_id'  => $id,
                    'status'  => $this->input->post('status_p', true),
                    'jenis'  => 'proposal',
                    'nama'      => '('.$label_rev.') '.$this->name,
                    'comment'   => $comment
                ];
                $this->M_hibah->insert_log($log);
                $this->notifikasi->suksesEdit('');
                redirect('reviewer/Review', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();
                redirect('reviewer/Review', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('reviewer/Review', 'refresh');
        }
    }
    
    public function perbaikan_laporan()
    {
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
            $id      = $this->input->post('id', true);
            $comment = $this->input->post('comment', true);
            $status = $this->input->post('status', true);
            $hibah   = $this->M_hibah->getOne($id);
            $label_rev = '';
            if ($hibah->reviewer1_id == $this->id) {
                $label_rev = 'Reviewer 1';
                $data['lap_reviewer1'] = $status;
            } else if ($hibah->reviewer2_id == $this->id) {
                $label_rev = 'Reviewer 2';
                $data['lap_reviewer2'] = $status;
            }
            if ($status == 1){
                $comment = $comment.' - ACC';
            }
            
            $data['comment'] = $hibah->comment . ' ------- Catatan Reviewer -------<br>' . $this->name . ' => ' . $comment . '.<br>';
            if ($this->M_hibah->update($data, $id)) {
                $log = [
                    'hibah_id'  => $id,
                    'status'  => $this->input->post('status_l', true),
                    'jenis'  => 'laporan',
                    'nama'      => '('.$label_rev.') '.$this->name,
                    'comment'   => $comment
                ];
                $this->M_hibah->insert_log($log);
                $this->notifikasi->suksesEdit('');
                redirect('reviewer/Review/laporan', 'refresh');
            } else {
                $this->notifikasi->gagalEdit();
                redirect('reviewer/Review/laporan', 'refresh');
            }
        } else {
            $this->notifikasi->valdasiError(validation_errors());
            redirect('reviewer/Review/laporan', 'refresh');
        }
    }
    
    public function hr()
    {
        $reviewer = $this->M_user->reviewers();
        $hibahs = $this->M_hibah->hasilReview();
        $params = array(
            'title'        => 'Hasil Review',
            'reviewers' => $reviewer,
            'hibahs'    => $hibahs,
            'page'        => 'hr'
        );
        $this->template($params);
    }

    public function laporan()
    {
        $reviewer = $this->M_user->reviewers();
        // $hibahs = $this->M_hibah->laporan();
        $pendahuluan = $this->M_hibah->laporanPendahuluan();
        $perbaikan = $this->M_hibah->laporanPerbaikan();
        $params = array(
            'title'         => 'Laporan',
            'reviewers'     => $reviewer,
            'pendahuluan'   => $pendahuluan,
            'perbaikan'     => $perbaikan,
            'page'          => 'laporan'
        );
        $this->template($params);
    }

    public function download()
    {
        $id = $this->input->get('id', true);
        $hibah = $this->M_hibah->getOne($id);
        $nama_file = $this->input->get('file', true);

        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/' . $hibah->kategori . '/proposal/' . $nama_file)) {
            force_download('./upload/' . $hibah->kategori . '/proposal/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function download2()
    {
        $id = $this->input->get('id', true);
        $hibah = $this->M_hibah->getOne($id);
        $nama_file = $this->input->get('file', true);

        if ($nama_file == '') {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
        if (file_exists('upload/' . $hibah->kategori . '/laporan/' . $nama_file)) {
            force_download('./upload/' . $hibah->kategori . '/laporan/' . $nama_file, NULL);
        } else {
            $this->notifikasi->gagalDownload();
            header('location:' . $_SERVER['HTTP_REFERER']);
        }
    }

    public function template($params = array())
    {
        if (count((array)$params) > 0) {
            if ($this->role == 'reviewer') {
                $params['menu']    = 'menu/menu';
            } else {
                redirect('warning', 'refresh');
            }
            $this->load->view('template', $params);
        } else {
            redirect('warning', 'refresh');
        }
    }
}
/* End of file Belakang.php */
/* Location: ./application/controllers/Belakang.php */