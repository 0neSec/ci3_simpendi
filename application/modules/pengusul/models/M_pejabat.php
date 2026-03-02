<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pejabat extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('pejabats')->result();
        return (count( (array)$data) > 0) ? $data : false;
    }
    
    public function kap3m()
    {
        $this->db->where('jabatan', 'Ketua P3M');
        $data = $this->db->get('pejabats')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function direktur()
    {
        $this->db->where('jabatan', 'Direktur');
        $data = $this->db->get('pejabats')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function wadir1()
    {
        $this->db->where('jabatan', 'wadir1');
        $data = $this->db->get('pejabats')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }

    public function kaprodi($prodi)
    {
        $this->db->where('jabatan', $prodi);
        $data = $this->db->get('pejabats')->row();
        return (count( (array)$data) > 0) ? $data : false;
    }
    public function dekan_by_fakultas($fakultas)
    {
        if (!$fakultas) return null;
        $this->db->where('jabatan', 'Dekan');
        $this->db->where('fakultas', $fakultas);
        $q = $this->db->get('pejabats');
        return ($q->num_rows() > 0) ? $q->row() : null;
    }


}
