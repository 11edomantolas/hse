<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengajuan_model extends CI_Model
{
    private $table_pengajuan = 'pengajuan_apd';
    private $table_detail = 'pengajuan_apd_detail';

    public function insert_pengajuan($data)
    {
        $this->db->insert($this->table_pengajuan, $data);
        return $this->db->insert_id();
    }

    public function insert_detail($data)
    {
        return $this->db->insert_batch($this->table_detail, $data);
    }

    public function get_all()
    {
        return $this->db
            ->order_by('created_at', 'DESC')
            ->get($this->table_pengajuan)
            ->result();
    }

    public function get_detail_by_pengajuan($id_pengajuan)
    {
        return $this->db
            ->where('id_pengajuan', $id_pengajuan)
            ->get($this->table_detail)
            ->result();
    }
    public function get_history()
    {
        return $this->db
            ->order_by('created_at', 'DESC')
            ->get($this->table_pengajuan)
            ->result();
    }

    public function get_detail($id_pengajuan)
    {
        return $this->db
            ->where('id_pengajuan', $id_pengajuan)
            ->get($this->table_detail)
            ->result();
    }
    public function get_history_with_detail()
    {
        $this->db->select("
            p.id_pengajuan,
            p.nama,
            p.departemen,
            p.jenis_permintaan,
            p.created_at,
            GROUP_CONCAT(
                CONCAT(d.nama_apd, ' (', d.jumlah, ')')
                SEPARATOR ', '
            ) AS daftar_apd
        ");
        $this->db->from('pengajuan_apd p');
        $this->db->join(
            'pengajuan_apd_detail d',
            'd.id_pengajuan = p.id_pengajuan',
            'left'
        );
        $this->db->group_by('p.id_pengajuan');
        $this->db->order_by('p.created_at', 'DESC');

        return $this->db->get()->result();
    }
    public function total_request()
    {
        return $this->db->count_all($this->table_pengajuan);
    }
}
