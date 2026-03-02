<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pencipta extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('penciptas')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function pencipta($id)
    {   $this->db->where('hki_id', $id);
        $data = $this->db->get('penciptas')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function prodi($prodi)
    {
        $this->db->where('prodi', $prodi);
        $data = $this->db->get('penciptas')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
    }
    
    public function insert($data)
    {
        return ($this->db->insert_batch('penciptas', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('penciptas', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('hki_id', $id)->delete('penciptas')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('penciptas')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

}
