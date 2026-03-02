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
    
    public function kontrol($id){
		$this->db->where('id', $id);
		$data = $this->db->get('kontrol')->result();
		return (count( (array)$data) > 0) ? $data : false;
	}
	
	public function insert($data)
    {
        return ($this->db->insert('kontrol', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('kontrol', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('kontrol')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('kontrol')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function reward()
    {
        $this->db->where('id', 2);
        $data = $this->db->get('kontrol')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
