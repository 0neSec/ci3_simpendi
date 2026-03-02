<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_anggota extends CI_Model
{
    public function insert($data)
    {
      return ($this->db->insert_batch('anggotas', $data)) ? true : false ;
    }

    public function anggota($id)
    {
      $this->db->where('hibah_id', $id);
      $data = $this->db->get('anggotas')->result();
      return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function delete($id)
    {
        return ($this->db->where('hibah_id', $id)->delete('anggotas')) ? true : false;
    }

    public function all()
    {
      $this->db->where('user_id', $this->id);
      $data = $this->db->get('anggotas')->result();
      return (count( (array)$data) > 0) ? $data : false;
    }

    public function getMany($id)
    {
        $this->db->where('hibah_id', $id);
        $data = $this->db->get('anggotas')->result_array();
        return (count((array)$data) > 0) ? $data : false;
    }

    public function jumlah($kategori)
    {
      $this->db->join('hibahs', 'hibahs.id = anggotas.hibah_id');
      $this->db->where('hibahs.kategori', $kategori);
      $this->db->where('anggotas.user_id', $this->id);
      $data = $this->db->get('anggotas')->result();
      return (count( (array)$data) > 0) ? count($data) : 0;

    }

}
