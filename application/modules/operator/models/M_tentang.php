<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_tentang extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('tentangs')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('tentangs', $data);
        return ($update) ? true : false;

    }
	
}
