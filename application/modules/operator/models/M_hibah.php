<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_hibah extends CI_Model
{
	public $column_order = ['hibahs.tahun', 'hibahs.judul', 'hibahs.prodi', 'hibahs.nominal', 'hibahs.kategori', 'users.name'];
	public $column_search = ['hibahs.tahun', 'hibahs.judul', 'hibahs.prodi', 'hibahs.nominal', 'hibahs.kategori', 'users.name'];
	public $order = ['hibahs.id' => 'DESC'];

	public function all()
	{
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function jumlah_keseluruhan($kategori)
	{
		$this->db->where('kategori', $kategori);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_semester($kategori, $tahun)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('tahun', $tahun);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_proposal($kategori)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('status_p', 5);
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_laporan($kategori)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('status_l', 5);
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function jumlah_prodi($kategori, $prodi)
	{
		$this->db->where('kategori', $kategori);
		$this->db->where('prodi', $prodi);
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? count($data) : 0;
	}

	public function nominal_semester($kategori, $semester)
	{
		$this->db->select_sum('nominal');
		$this->db->where('kategori', $kategori);
		$this->db->where('tahun', $semester);
		$data = $this->db->get('hibahs')->row();
		return ($data->nominal > 0) ? (float)$data->nominal / 1000000 : 0;
	}

	public function nominal_prodi($kategori, $prodi)
	{
		$this->db->select_sum('nominal');
		$this->db->where('kategori', $kategori);
		$this->db->where('prodi', $prodi);
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->row();
		return ($data->nominal > 0) ? (float)$data->nominal / 1000000 : 0;
	}

	public function penelitian()
	{
		$this->db->where('kategori', 'penelitian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function pengabdian()
	{
		$this->db->where('kategori', 'pengabdian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function _get_datatables_query($kategori, $tahun, $prodi)
	{
		$this->db->select('hibahs.*, users.name as ketua, jurnals.nama as jurnal, jurnals.judul as judul_jurnal, jurnals.url, jurnals.status');
		$this->db->from('hibahs');
		$this->db->join('users', 'hibahs.user_id = users.id', 'left');
		// $this->db->join('anggotas', 'anggotas.hibah_id = hibahs.id', 'inner');
		$this->db->join('jurnals', 'hibahs.id = jurnals.hibah_id', 'left');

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
			$this->db->where('hibahs.kategori', $kategori);
		}
		if (!empty($tahun)) {
			$this->db->where('hibahs.tahun', $tahun);
		}
			if ($prodi) {
			$this->db->where('hibahs.prodi', $prodi);
		}
		if (isset($_POST['order'])) {
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} elseif (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
		$this->db->group_by('hibahs.id');
	}

	public function get_datatables($kategori = null, $tahun = null, $prodi = null)
	{
		$this->_get_datatables_query($kategori, $tahun, $prodi);
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		$query = $this->db->get();
		return $query->result();
	}

	public function count_filtered($kategori = null, $tahun = null, $prodi = null)
	{
		$this->_get_datatables_query($kategori, $tahun, $prodi);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all($kategori = null, $tahun = null, $prodi = null)
	{
		$this->db->from('hibahs');
		if (!empty($kategori)) {
			$this->db->where('kategori', $kategori);
		}
		if (!empty($tahun)) {
			$this->db->where('tahun', $tahun);
		}
		if (!empty($prodi)) {
			$this->db->where('prodi', $prodi);
		}
		return $this->db->count_all_results();
	}

	public function usulanBaru()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_p', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function usulanBaruTahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_p', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function perbaikanUsulan()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_p', 3);
		$this->db->or_where('status_p', 5);
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'penelitian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function perbaikanUsulanTahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_p', 3);
		$this->db->or_where('status_p', 5);
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'penelitian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function laporanPendahuluan()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function laporanPendahuluanTahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function perbaikanLaporan()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 2);
		$this->db->or_where('tahun', $this->semester);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 3);
		$this->db->or_where('tahun', $this->semester);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 5);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function perbaikanLaporanTahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 2);
		$this->db->or_where('tahun', $tahun);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 3);
		$this->db->or_where('tahun', $tahun);
		$this->db->where('kategori', 'penelitian');
		$this->db->where('status_l', 5);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function usulanBaru2()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_p', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function usulanBaru2Tahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_p', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function perbaikanUsulan2()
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

	public function perbaikanUsulan2Tahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_p', 3);
		$this->db->or_where('status_p', 5);
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'pengabdian');
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function laporanPendahuluan2()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function laporanPendahuluan2Tahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 1);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function perbaikanLaporan2()
	{
		$this->db->where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 2);
		$this->db->or_where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 3);
		$this->db->or_where('tahun', $this->semester);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 5);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function perbaikanLaporan2Tahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 2);
		$this->db->or_where('tahun', $tahun);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 3);
		$this->db->or_where('tahun', $tahun);
		$this->db->where('kategori', 'pengabdian');
		$this->db->where('status_l', 5);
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
		$this->db->where('status_p', $status);
		$update = $this->db->update('hibah_log', $data);
		return ($update) ? true : false;
	}

	public function insert_log($data)
	{
		return ($this->db->insert('hibah_log', $data)) ? true : false;
	}

	public function getOne($id)
	{
		$this->db->where('id', $id);
		$data = $this->db->get('hibahs')->row();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function delete($id)
	{
		return ($this->db->where('id', $id)->delete('hibahs')) ? true : false;
	}

	public function total($id, $kat, $tahun = null)
	{
		if ($tahun != null) {
			$this->db->where('tahun', $tahun);
		}
		$this->db->where('user_id', $id);
		$this->db->where('kategori', $kat);
		$data = $this->db->get('hibahs')->num_rows();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function get_semester()
	{
		$this->db->where('tahun', $this->semester);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function get_semester_tahun($tahun)
	{
		$this->db->where('tahun', $tahun);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	public function export_sinta($tahun)
	{
		$this->db->where('tahun', $tahun);
		$data = $this->db->get('hibahs')->result();
		return (count((array)$data) > 0) ? $data : false;
	}

	// custom enkripsi
	public function enkrip($string)
	{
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

	public function dekrip($string)
	{
		global $bumbu_racikan;
		$bumbu = md5(str_replace("=", "", base64_encode("bunghasta.com")));
		$katakata = false;
		$metodeenkrip = "AES-256-CBC";
		$kunci = hash('sha256', $bumbu);
		$kodeiv = substr(hash('sha256', $bumbu), 0, 16);

		$katakata = openssl_decrypt(base64_decode($string), $metodeenkrip, $kunci, 0, $kodeiv);
		return $katakata;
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
	public function nilai3()
	{
		$this->db->from('hibahs');
		$this->db->join('penilaian2', 'hibahs.id = penilaian2.hibah_id', 'inner');
		$this->db->where('hibahs.tahun', $this->semester);
		$this->db->where('hibahs.status_p !=', 6);
		$this->db->where('hibahs.kategori', 'pengabdian');
		$data = $this->db->get()->result();
		return (count((array)$data) > 0) ? $data : false;
	}

}
