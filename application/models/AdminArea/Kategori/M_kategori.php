<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kategori extends CI_Model {

    private $table = 'cat_article'; // nama tabel di database

    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['cat_id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('cat_id', $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('cat_id', $id)->delete($this->table);
    }

    public function search($term) {
        $this->db->like('LOWER(nama)', strtolower($term));
        return $this->db->get($this->table)->result();
    }


}
