<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi_model extends CI_Model {
    public function lihatData()
    {
        return $this->db->get('prodi')->result();
    }

    public function simpan($data)
    {
        return $this->db->insert('prodi', $data);
    }

    public function edit_data($where)
    {
        return $this->db->get_where('prodi', $where);
    }

    public function update_data($where, $data)
    {
        $this->db->where($where);
        return $this->db->update('prodi', $data);
    }
    
    public function hapus_data($where)
    {
        $this->db->where($where);
        return $this->db->delete('prodi');
    }
}