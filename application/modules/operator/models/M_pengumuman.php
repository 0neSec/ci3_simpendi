<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengumuman extends CI_Model
{
    public function all($kategori = null, $limit = null)
    {
        if ($kategori != null){
            $this->db->where('kategori', $kategori);
        }
        if ($limit != null){
            $this->db->limit($limit);
        }
        $this->db->order_by('created_at', 'DESC');
        $data = $this->db->get('pengumumans')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
