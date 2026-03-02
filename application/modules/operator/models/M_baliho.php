<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_baliho extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('balihos')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
