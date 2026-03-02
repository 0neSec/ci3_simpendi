<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_infografis extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('infografis')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function filter()
    {
        $this->db->group_by("filter");
        $data = $this->db->get('infografis')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
