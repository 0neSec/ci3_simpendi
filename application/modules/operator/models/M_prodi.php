<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_prodi extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('prodis')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function prodi($id){
		$this->db->where('id', $id);
		$data = $this->db->get('prodis')->result();
		return (count( (array)$data) > 0) ? $data : false;
	}
	
	public function insert($data)
    {
        return ($this->db->insert('prodis', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('prodis', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('prodis')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('prodis')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
