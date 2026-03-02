<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_luaran extends CI_Model
{
    public function all()
    {
      $data = $this->db->get('luarans')->result();
      return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function insert($data)
    {
      return ($this->db->insert_batch('luarans', $data)) ? true : false ;
    }

    public function luaran($id)
    {
      $this->db->where('hibah_id', $id);
      $data = $this->db->get('luarans')->result();
      return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function delete($id)
    {
        return ($this->db->where('hibah_id', $id)->delete('luarans')) ? true : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('luarans')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function getMany($id)
    {
        $this->db->where('hibah_id', $id);
        $data = $this->db->get('luarans')->result_array();
        return (count((array)$data) > 0) ? $data : false;
    }

    public function jumlah($kategori)
    {
      $this->db->join('hibahs', 'hibahs.id = luarans.hibah_id');
      $this->db->where('hibahs.kategori', $kategori);
      $data = $this->db->get('luarans')->result();
      return (count( (array)$data) > 0) ? count($data) : 0;

    }

}