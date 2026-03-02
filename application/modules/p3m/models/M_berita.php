<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_berita extends CI_Model
{
    public function all($like = null, $limit = null, $batas = null)
    {
        if ($like != null){
            $this->db->like('judul', $like);
        }
        if ($limit != null && $batas === null){
            $this->db->limit($limit);
        }
        if ($batas != null){
            $this->db->limit($batas, $limit);
        }
        $this->db->order_by('created_at', 'DESC');
        $data = $this->db->get('beritas')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function getOne($where)
    {
        $this->db->where('id', $where);
        $data = $this->db->get('beritas')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
