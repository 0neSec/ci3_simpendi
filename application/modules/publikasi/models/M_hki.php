<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_hki extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('hkis')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function hki($id)
    {   
        $this->db->where('id', $id);
        $data = $this->db->get('hkis')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function jumlah_hki()
    {
        $data = $this->db->get('hkis')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
    }

    public function jenis($jenis)
    {
        $this->db->where('jenis', $jenis);
        $data = $this->db->get('hkis')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
    }
    
    public function insert($data)
    {
        return ($this->db->insert('hkis', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('hkis', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('hkis')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('hkis')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

}
