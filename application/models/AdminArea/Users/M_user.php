<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {

    private $table = 'tb_users'; // nama tabel di database

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['usr_id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('usr_id', $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('usr_id', $id)->delete($this->table);
    }
}
