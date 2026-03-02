<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pejabat extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('pejabats')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function pejabat($id){
		$this->db->where('id', $id);
		$data = $this->db->get('pejabats')->result();
		return (count( (array)$data) > 0) ? $data : false;
	}
	
	public function insert($data)
    {
        return ($this->db->insert('pejabats', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('pejabats', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('pejabats')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('pejabats')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
	
}
