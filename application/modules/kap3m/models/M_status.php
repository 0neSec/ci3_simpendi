<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_status extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('statuss')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('statuss')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('statuss', $data);
        return ($update) ? true : false;
    }

}
