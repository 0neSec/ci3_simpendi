<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_hibah extends CI_Model
{
	public $column_order = ['hibahs.tahun', 'hibahs.judul', 'hibahs.prodi', 'hibahs.nominal'];
	public $column_search = ['hibahs.tahun', 'hibahs.judul', 'hibahs.prodi', 'hibahs.nominal'];
	public $order = ['hibahs.tahun' => 'DESC'];

	private function _filterProdiIfKaprodi()
	{
		$session = $this->session->userdata('log_in');
		if (!empty($session) && isset($session['role']) && $session['role'] == 'kaprodi') {
			$this->db->where('prodi', $session['prodi']);
		}
	}

	public function all()
	{
		$this->db->where('kategori', 'penelitian');
		$this->_filterProdiIfKaprodi(); 
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}
	public function all2()
	{
		$this->db->where('kategori', 'pengabdian');
		$this->_filterProdiIfKaprodi(); 
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function jumlah_keseluruhan($kategori)
	{
		$this->db->where('kategori', $kategori);
		$this->_filterProdiIfKaprodi(); 
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_semester($kategori, $tahun)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('tahun', $tahun);
		$this->_filterProdiIfKaprodi(); 
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_proposal($kategori)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('status_p', 5);
		$this->db->where('tahun', $this->semester);
		$this->_filterProdiIfKaprodi();
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_laporan($kategori)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('status_l', 5);
		$this->db->where('tahun', $this->semester);
		$this->_filterProdiIfKaprodi();
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}
	public function jumlah_laporan_per_user($kategori = null, $semester = null)
	{
		$this->db->select('users.name, COUNT(hibahs.id) as total');
		$this->db->from('hibahs');
		$this->db->join('users', 'users.id = hibahs.user_id', 'left');
		$this->db->where('hibahs.status_l', 5);
		if ($kategori !== null) {
			$this->db->where('hibahs.kategori', $kategori);
		}
		$session = $this->session->userdata('log_in');
		if (!empty($session) && isset($session['role']) && $session['role'] == 'kaprodi') {
			$prodi_kaprodi = $session['prodi'];
			$this->db->where('hibahs.prodi', $prodi_kaprodi);
		}

		if ($semester !== null) {
			$this->db->where('hibahs.tahun', $semester);
		}

		$this->db->group_by('hibahs.user_id');
		$this->db->order_by('total', 'DESC');

		$query = $this->db->get();
		return ($query->num_rows() > 0) ? $query->result() : [];
	}
	
	public function usulanBaru()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where_in('status_p', [1, 3]); 
		$this->db->where('kategori', 'penelitian');
		$this->_filterProdiIfKaprodi(); 
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function usulanBaru2()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where_in('status_p', [1, 3]); 
		$this->db->where('kategori', 'pengabdian');
		$this->_filterProdiIfKaprodi(); 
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

}