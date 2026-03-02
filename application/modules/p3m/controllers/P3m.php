<?php
defined('BASEPATH') or exit('No direct script access allowed');
class P3m extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_kontak');
        $this->load->model('M_panduan');
        $this->load->model('M_tentang');
        $this->load->model('M_pengumuman');
        $this->load->model('M_ejurnal');
        $this->load->model('M_baliho');
        $this->load->model('M_berita');
        $this->load->model('M_tim');
        $this->load->model('M_prakata');
        $this->load->model('M_infografis');
        $this->kontak = $this->M_kontak->all();

    }

    public function index()
    {
        $ejurnal = $this->M_ejurnal->all();
        $baliho = $this->M_baliho->all();
        $berita = $this->M_berita->all(null, 1);
        $pengumuman = $this->M_pengumuman->all(null, 5);
        $infografis = $this->M_infografis->all();
        $params = array(
            'title' => 'P3M - Pusat Penelitian dan Pengabdian Masyarakat',
            'balihos' => $baliho,
            'beritas' => $berita,
            'infografis' => $infografis,
            'pengumumans' => $pengumuman,
            'ejurnals' => $ejurnal,
            'page'	=> 'home');
        $this->load->view('template', $params);
    }

    public function tentang()
    {
        $tentang = $this->M_tentang->all();
        $params = array(
            'title' => 'Tentang Kami',
            'tentang' => $tentang,
            'page'	=> 'tentang');
        $this->load->view('template', $params);
    }

    public function tim()
    {
        $tim = $this->M_tim->all();
        $params = array(
            'title' => 'Tim Kami',
            'tims' => $tim,
            'page'	=> 'tim');
        $this->load->view('template', $params);
    }

    public function prakata()
    {
        $prakata = $this->M_prakata->all();
        $params = array(
            'title' => 'Prakata',
            'prakatas' => $prakata,
            'page'	=> 'prakata');
        $this->load->view('template', $params);
    }

    public function panduan()
    {
        $panduan = $this->M_panduan->all();
        $params = array(
            'title' => 'Panduan',
            'panduans' => $panduan,
            'page'	=> 'panduan');
        $this->load->view('template', $params);
    }

    public function infografis()
    {
        $filter = $this->M_infografis->filter();
        $infografis = $this->M_infografis->all();
        $params = array(
            'title' => 'Infografis',
            'filters' => $filter,
            'infografis' => $infografis,
            'page'	=> 'infografis');
        $this->load->view('template', $params);
    }

    public function pengumuman()
    {
        $dikti = $this->M_pengumuman->all('dikti');
        $institusi = $this->M_pengumuman->all('institusi');
        $pelatihan = $this->M_pengumuman->all('pelatihan');
        $lain = $this->M_pengumuman->all('lain');
        $params = array(
            'title' => 'Pengumuman',
            'diktis' => $dikti,
            'institusis' => $institusi,
            'pelatihans' => $pelatihan,
            'lains' => $lain,
            'page'	=> 'pengumuman');
        $this->load->view('template', $params);
    }

    public function berita()
    {
        $search = (null != ($this->input->post('search')))? $this->input->post('search', true) : null;
        $search = (null != ($this->input->get('search')))? $this->input->get('search', true) : $search;
        $hal = (null != ($this->input->get('hal')))? (int)$this->input->get('hal', true) : 1;
        $prev = $hal - 1;
        $next = $hal + 1;
        $data = $this->M_berita->all($search);
        $perH = 4;
        $total = count($data);
        $halaman = ceil($total/$perH);
        $awal = ($hal != 1) ? (($hal-1)*$perH) : 0;
        $akhir = ($hal*$perH);
        $paginasi = $this->M_berita->all($search, $awal, $akhir);
        $recent = $this->M_berita->all(null, 4);
        $params = array(
            'title' => 'Berita',
            'halaman' => $halaman,
            'hal' => $hal,
            'search' => $search,
            'prev' => $prev,
            'next' => $next,
            'beritas' => $paginasi,
            'recents' => $recent,
            'page'	=> 'berita');
        $this->load->view('template', $params);
    }

    public function detail()
    {
        $id = (null != ($this->input->get('id')))? $this->input->get('id', true) : null;
        $berita = $this->M_berita->getOne($id);
        $recent = $this->M_berita->all(null, 4);
        $params = array(
            'title' => 'Detail Berita',
            'berita' => $berita,
            'recents' => $recent,
            'page'	=> 'detail');
        $this->load->view('template', $params);
    }

    public function kontak()
    {
        $params = array(
            'title' => 'Kontak',
            'kontaks' => $this->kontak,
            'page'	=> 'kontak');
        $this->load->view('template', $params);
    }
}