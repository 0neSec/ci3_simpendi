<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_anggota extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('anggotas')->result();
        return (count( (array)$data) > 0) ? $data : false;
	}
	
	public function anggota($id){
		$this->db->where('hibah_id', $id);
		$data = $this->db->get('anggotas')->result();
		return (count( (array)$data) > 0) ? $data : false;
	}
	
	public function insert($data)
    {
        return ($this->db->insert_batch('anggotas', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('anggotas', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('hibah_id', $id)->delete('anggotas')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('anggotas')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
}
