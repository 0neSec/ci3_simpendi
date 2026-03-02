<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_tahun extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('tahuns')->result();
        return (count((array)$data) > 0) ? $data : false;
    }

    public function latestYear()
    {
        $data = $this->db->select('tahun')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('tahuns')
            ->row();

        return $data ? $data->tahun : false;
    }


    public function insert($data)
    {
        return ($this->db->insert('tahuns', $data)) ? true : false;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('tahuns', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('tahuns')) ? true : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('tahuns')->row();
        return (count((array)$data) > 0) ? $data : false;
    }
}
