<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_hibah extends CI_Model
{
    public function all()
    {
		$this->db->where('reviewer1_id', $this->id);
		$this->db->or_where('reviewer2_id', $this->id);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
	}

	public function jumlah_semester($tahun)
	{
		$this->db->where('reviewer1_id', $this->id);
		$this->db->where('tahun', $tahun);
		$this->db->or_where('reviewer2_id', $this->id);
		$this->db->where('tahun', $tahun);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_sudah()
	{
		$this->db->where('reviewer1_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('nilai1 !=', null);
		$this->db->or_where('reviewer2_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('nilai2 !=', null);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_belum()
	{
		$this->db->where('reviewer1_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('nilai1', null);
		$this->db->or_where('reviewer2_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('nilai2', null);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_review()
	{
		$this->db->where('reviewer1_id', $this->id);
		$this->db->or_where('reviewer2_id', $this->id);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_hibah($kategori, $tahun)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('tahun', $tahun);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
	}
	
    public function usulanBaru()
    {
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer1_id', $this->id);
		$this->db->where('status_p', 1);
		$this->db->or_where('reviewer2_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('status_p', 1);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
	}
	
    public function perbaikanUsulan()
    {
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer1_id', $this->id);
		$this->db->where('status_p', 3);
		$this->db->or_where('reviewer2_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('status_p', 3);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
	}

	public function hasilReview()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer1_id', $this->id);
		$this->db->where('status_p !=', 1);
		$this->db->or_where('reviewer2_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('status_p !=', 1);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
	}

	public function laporan()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer1_id', $this->id);
		$this->db->where('status_l !=', '');
		$this->db->or_where('reviewer2_id', $this->id);
		$this->db->where('tahun', $this->semester);
		$this->db->where('status_l !=', '');
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
	}
	
	public function laporanPendahuluan()
	{
		$this->db->where('status_l', 1);
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer1_id', $this->id);
		$this->db->or_where('status_l', 1);
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer2_id', $this->id);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function laporanPerbaikan()
	{
		$this->db->where('status_l >=', 3);
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer1_id', $this->id);
		$this->db->or_where('status_l >=', 3);
		$this->db->where('tahun', $this->semester);
		$this->db->where('reviewer2_id', $this->id);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}


	public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('hibahs', $data);
        return ($update) ? true : false;
	}
	
	public function update_log($data, $id, $status)
	{
		$this->db->where('hibah_id', $id);
		$this->db->where('status', $status);
		$update = $this->db->update('hibah_log', $data);
		return ($update) ? true : false;
	}

    public function insert_log($data)
    {
        return ($this->db->insert('hibah_log', $data)) ? true : false ;
    }
	
	public function getOne($id)
	{
		$this->db->where('id', $id);
		$data = $this->db->get('hibahs')->row();
		return (count( (array)$data) >0) ? $data : false;
	}

	public function luaran_wajib($id)
    {
        $this->db->where('hibah_id', $id);
        $data = $this->db->get('jurnals')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
	// custom enkripsi
	public function enkrip($string){
		global $bumbu_racikan;
		$bumbu = md5(str_replace("=", "", base64_encode("bunghasta.com")));
		$katakata = false;
		$metodeenkrip = "AES-256-CBC";
		$kunci = hash('sha256', $bumbu);
		$kodeiv = substr(hash('sha256', $bumbu), 0, 16);
		
		$katakata = str_replace("=", "", openssl_encrypt($string, $metodeenkrip, $kunci, 0, $kodeiv));
		$katakata = str_replace("=", "", base64_encode($katakata));
		
		return $katakata;
	}

	public function dekrip($string){
		global $bumbu_racikan;
		$bumbu = md5(str_replace("=", "", base64_encode("bunghasta.com")));
		$katakata = false;
		$metodeenkrip = "AES-256-CBC";
		$kunci = hash('sha256', $bumbu);
		$kodeiv = substr(hash('sha256', $bumbu), 0, 16);
		
		$katakata = openssl_decrypt(base64_decode($string), $metodeenkrip, $kunci, 0, $kodeiv);
		return $katakata;
	}
}