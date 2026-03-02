<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_jurnal extends CI_Model
{
    public function all()
    {
        $this->db->order_by("id", "desc");
        $data = $this->db->get('jurnals')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function jurnal()
    {   
        $this->db->order_by("id", "desc");
        $this->db->where('user_id', $this->id);
        $this->db->or_where('user_id2', $this->id);
        $this->db->or_where('user_id3', $this->id);
        $data = $this->db->get('jurnals')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function pReward()
    {   
        $this->db->where('user_id', $this->id);
        // $this->db->where('verifikasi', 1);
        $data = $this->db->get('jurnals')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function insert($data)
    {
        return ($this->db->insert('jurnals', $data)) ? true : false ;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('jurnals', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('jurnals')) ? true : false ;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('jurnals')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function jumlah()
    {
        $this->db->where('user_id', $this->id);
        $this->db->or_where('user_id2', $this->id);
        $this->db->or_where('user_id3', $this->id);
        $data = $this->db->get('jurnals')->result();
        return (count( (array)$data) > 0) ? count($data) : 0;
    }

    public function luaran_wajib($id)
    {
        $this->db->where('hibah_id', $id);
        $data = $this->db->get('jurnals')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

}
