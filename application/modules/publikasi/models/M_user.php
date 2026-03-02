<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_user extends CI_Model
{
    public function anggotas()
    {
        $this->db->where('role', 'pengusul');
        $data = $this->db->get('users')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function ketua($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('users')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function anggota($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('users')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function reviewer($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('users')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function reviewers()
    {
        $this->db->where('role', 'reviewer');
        $data = $this->db->get('users')->result();
        return (count( (array)$data) > 0) ? $data : false; 
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('users', $data);
        return ($update) ? true : false;
    }

    public function insert($data)
    {
        return ($this->db->insert('users', $data)) ? true : false ;
    }

}
