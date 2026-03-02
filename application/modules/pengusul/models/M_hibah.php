<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_hibah extends CI_Model
{
    public function insert($data)
    {
        return ($this->db->insert('hibahs', $data)) ? true : false ;
    }

    public function insert_log($data)
    {
        return ($this->db->insert('hibah_log', $data)) ? true : false ;
    }

    public function usulanBaru($kategori = null)
    {
        $this->db->where('tahun', $this->semester);
        $this->db->where('kategori', $kategori);
        $this->db->where('user_id', $this->id);
		$this->db->where('status_p', 1);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function revisi1()
    {
        $this->db->where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
		$this->db->where('status_p', 2);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status_p', 3);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status_p', 4);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status_p', 5);
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('hibahs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function laporan1()
    {
        $this->db->where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status_p', 5);
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('hibahs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function revisi_laporan1()
    {
        $this->db->where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status_l', 2);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status_l', 3);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status_l', 5);
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('hibahs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function revisi2()
    {
        $this->db->where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
		$this->db->where('status_p', 2);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status_p', 3);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status_p', 4);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status_p', 5);
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('hibahs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function laporan2()
    {
        $this->db->where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status_p', 5);
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('hibahs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function revisi_laporan2()
    {
        $this->db->where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status_l', 2);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status_l', 3);
        $this->db->where('user_id', $this->id);
        $this->db->or_where('tahun', $this->semester);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status_l', 5);
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('hibahs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('hibahs', $data);
        return ($update) ? true : false;
    }
    
    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('hibahs')) ? true : false;
    }

    public function delete_log($id)
    {
        return ($this->db->where('hibah_id', $id)->delete('hibah_log')) ? true : false;
    }

    public function all()
    {
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function jumlah($kategori)
    {
        $this->db->where('user_id', $this->id);
        $this->db->where('kategori', $kategori);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('hibahs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function mahasiswa($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('hibahs')->row();
        $i =0; $m1 = $data->mahasiswa1; $m2 = $data->mahasiswa2;
        if (($m1 != '') && ($m2 != '')){
            $i = 2;
        } else if (($m1 != '') && ($m2 == '')){
            $i = 1;
        } else if (($m1 == '') && ($m2 != '')){
            $i = 1;
        } else if (($m1 == '') && ($m2 == '')){
            $i = 0;
        }
        return $i;
    }

    public function cek_input($id, $kat, $awal, $akhir)
    {
        $this->db->where('user_id', $id);
        $this->db->where('kategori', $kat);
        $this->db->where('created_at <=', $akhir);
        $this->db->where('created_at >=', $awal);
        $data = $this->db->get('hibahs')->result_array();
        return (count((array)$data) > 0) ? $data : false;
    }
    public function getHibah($tahun, $kat, $id)
    {
		$this->db->where('tahun', $tahun);
		$this->db->where('kategori', $kat);
        $this->db->where('user_id', $id);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
	} 
    public function getLaporan($tahun, $kat, $id)
    {
		$this->db->where('tahun', $tahun);
		$this->db->where('status_p', 5);
		$this->db->where('kategori', $kat);
        $this->db->where('user_id', $id);
        $data = $this->db->get('hibahs')->result();
        return (count( (array)$data) > 0) ? $data : false;
	}

    public function getHibah_id($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('hibahs')->result_array();
        return (count( (array)$data) > 0) ? $data : false;
	} 
    
    public function logHibah($id, $jenis)
    {
        $this->db->order_by('created_at', 'DESC');
        $this->db->where('hibah_id', $id);
        $this->db->where('jenis', $jenis);
        $data = $this->db->get('hibah_log')->result_array();
        return (count( (array)$data) > 0) ? $data : false;
	} 
    
    public function selesai($user_id, $luaran, $status) 
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('status_l', $status);
        // $this->db->like('luaran', $luaran, 'both');
        $data = $this->db->get('hibahs')->result_array();
        return (count( (array)$data) > 0) ? $data : false;
	} 
    public function reset_acc_kaprodi($id)
    {
        $this->db->set('acc_kaprodi', 'pending');
        $this->db->set('status_p', '1');
        $this->db->where('id', $id);
        return $this->db->update('hibahs');
    }

}