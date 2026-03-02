<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_hibah extends CI_Model
{
	public $column_order = ['hibahs.tahun', 'hibahs.judul', 'hibahs.prodi', 'hibahs.nominal'];
	public $column_search = ['hibahs.tahun', 'hibahs.judul', 'hibahs.prodi', 'hibahs.nominal'];
	public $order = ['hibahs.tahun' => 'DESC'];

	public function all()
	{
		$this->db->where('kategori', 'pengabdian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function jumlah_keseluruhan()
	{
		$this->db->where('kategori', 'pengabdian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_semester($tahun)
	{
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('tahun', $tahun);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_proposal()
	{
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_p', 5);
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_laporan()
	{
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 5);
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_prodi($prodi)
	{
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('prodi', $prodi);
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function usulanBaru()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('status_p', 1);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('acc_kaprodi', 'acc'); 
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}


	public function perbaikanUsulan()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_p', 3);
		$this->db->or_where('status_p', 5);
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function laporanPendahuluan()
	{
		$this->db->where('status_l', 1);
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function laporanPerbaikan()
	{
		$this->db->where('status_l', 3);
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$this->db->or_where('status_l', 5);
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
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
		return (count((array)$data) > 0) ? $data : false;
	}

	public function _get_datatables_query($kategori)
	{
		// $this->db->select('hibahs.judul', 'hibahs.proposal', 'hibahs.laporan', 'hibahs.judul', 'users.name', 'users.username', 'hibahs.prodi', 'hibahs.nominal');
		$this->db->from('hibahs');
		// $this->db->join('users', 'users.id = hibahs.user_id');
		// // $this->db->join('anggotas', 'anggotas.hibah_id = hibahs.id', 'inner');
		$i = 0;

		foreach ($this->column_search as $item) {
			if ($_POST['search']['value']) {
				if ($i === 0) {
					$this->db->group_start();
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}

				if (count($this->column_search) - 1 == $i) {
					$this->db->group_end();
				}
			}
			$i++;
		}

		if (!empty($kategori)) {
			$this->db->where('kategori', $kategori);
		}
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} elseif (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
		$this->db->where('hibahs.status_p !=', 6);
		$this->db->group_by('hibahs.id');
	}

	public function get_datatables($kategori = null)
	{
		$this->_get_datatables_query($kategori);
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	public function count_filtered($kategori = null)
	{
		$this->_get_datatables_query($kategori);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all($kategori = null)
	{
		$this->db->from('hibahs');
		if (!empty($kategori)) {
			$this->db->where('kategori', $kategori);
		}
		return $this->db->count_all_results();
	}

	public function nilai()
	{
		$this->db->from('hibahs');
		$this->db->join('penilaian', 'hibahs.id = penilaian.hibah_id', 'inner');
		$this->db->where('hibahs.tahun', $this->semester);
		$this->db->where('hibahs.status_p !=', 6);
		$this->db->where('hibahs.kategori', 'pengabdian');
		$data = $this->db->get()->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function nilai2()
	{
		$this->db->from('hibahs');
		$this->db->join('penilaian2', 'hibahs.id = penilaian2.hibah_id', 'inner');
		$this->db->where('hibahs.tahun', $this->semester);
		$this->db->where('hibahs.status_p !=', 6);
		$this->db->where('hibahs.kategori', 'pengabdian');
		$data = $this->db->get()->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function koreksi_nilai()
	{
		$hibahs = $this->nilai2();
		if ($hibahs != '') {
			foreach ($hibahs as $hibah){
				$a = $hibah->a;
				$b = $hibah->b;
				$c = $hibah->c;
				$d = $hibah->d;
				$e = $hibah->e;
				$f = $hibah->f;
				$g = $hibah->g;
				$h = $hibah->h;
				$i = $hibah->i;
				$j = $hibah->j;
				$total = 0.0;
				$total = ((5 * (float)$a) + (15 * (float)$b) + (10 * (float)$c) + (15 * (float)$d) + (15 * (float)$e) + (5 * (float)$f) + (5 * (float)$g) + (10 * (float)$h) + (15 * (float)$i) + (5 * (float)$j)) / 100;
				
				if ($hibah->reviewer_id == $hibah->reviewer1_id) {
					$data['nilai1'] = $total;
				} else {
					$data['nilai2'] = $total;
				}
				
				$this->db->where('id', $hibah->hibah_id);
				$update = $this->db->update('hibahs', $data);
			}
		}
		return "done";
	}
}