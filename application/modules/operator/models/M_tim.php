<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_tim extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('tims')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
