<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_prodi extends CI_Model
{
    public function all()
    {
        return $this->db->get('prodis')->result();
    }

    public function get_fakultas_by_prodi($prodi_name)
    {
        if (!$prodi_name) return null;
        $this->db->select('fakultas');
        $this->db->where('prodi', $prodi_name);
        $q = $this->db->get('prodis');
        if ($q->num_rows() > 0) {
            return $q->row()->fakultas;
        }
        return null;
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('prodis', ['id' => $id])->row();
    }
}
