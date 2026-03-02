<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_jenis extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('jenis_hkis')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function syarat($id)
    {   
        $this->db->where('id', $id);
        $data = $this->db->get('jenis_hkis')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function jenis($jenis)
    {
        
    }
    
    public function insert($data)
    {
        return ($this->db->insert('jenis_hkis', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('jenis_hkis', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('jenis_hkis')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('jenis_hkis')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

}
