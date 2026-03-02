<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_mandiri extends CI_Model
{
    public function insert($data)
    {
        return ($this->db->insert('mandiris', $data)) ? true : false ;
    }

 
    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('mandiris', $data);
        return ($update) ? true : false;
    }
    
    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('mandiris')) ? true : false;
    }


    public function all()
    {
        $this->db->where('user_id', $this->id);
        $data = $this->db->get('mandiris')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('mandiris')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function get_laporan($user_id, $kategori)
    {
        $this->db->limit(1);
        $this->db->where('user_id', $user_id);
        $this->db->where('kategori', $kategori);
        $this->db->where('status !=', 5);
        $data = $this->db->get('mandiris')->row();
        return (count( (array)$data) > 0) ? $data : false;
	} 
    
    public function PenelitianM()
    {
        $this->db->where('user_id', $this->id);
        $this->db->where('kategori', 'penelitian');
        $this->db->where('status', 5);
        $data = $this->db->get('mandiris')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function PengabdianM()
    {
        $this->db->where('user_id', $this->id);
        $this->db->where('kategori', 'pengabdian');
        $this->db->where('status', 5);
        $data = $this->db->get('mandiris')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function selesai($user_id, $luaran, $status)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('status', $status);
        $this->db->like('luaran', $luaran, 'both');
        $data = $this->db->get('mandiris')->result_array();
        return (count( (array)$data) > 0) ? $data : false;
	} 

}