<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_apd_model extends CI_Model
{
    private $table = 'data_apd';

    public function get_all()
    {
        return $this->db->order_by('id', 'DESC')
            ->get($this->table)
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row(); // ⬅️ OBJECT
    }

    public function total_apd()
    {
        return $this->db->count_all($this->table);
    }


    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, [
            'id' => $id
        ]);
    }

    public function cek_duplikat($nama_apd, $id = null)
    {
        $this->db->where('nama_apd', $nama_apd);

        if ($id !== null) {
            $this->db->where('id !=', $id);
        }

        return $this->db->get($this->table)->row();
    }
}
