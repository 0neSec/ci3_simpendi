<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_ejurnal extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('ejurnals')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
