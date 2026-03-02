<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_kontrol extends CI_Model
{
    public function all()
    {
        $this->db->where('id', 1);
        $data = $this->db->get('kontrol')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('kontrol', $data);
        return ($update) ? true : false;
    }

    public function reward()
    {
        $this->db->where('id', 2);
        $data = $this->db->get('kontrol')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
}
