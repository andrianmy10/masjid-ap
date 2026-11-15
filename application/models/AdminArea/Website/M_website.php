<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_website extends CI_Model
{
    // Ambil data TERAKHIR (Apapun ID-nya)
    public function getIdentitas()
    {
        $this->db->order_by('web_id', 'DESC'); // Urutkan dari ID paling gede
        $this->db->limit(1); // Ambil 1 aja
        return $this->db->get('tb_identitas')->row();
    }

    // Update data (Otomatis cari ID terakhir buat di-update)
    public function updateIdentitas($data)
    {
        // 1. Cari dulu ID terakhirnya berapa
        $this->db->select('web_id');
        $this->db->order_by('web_id', 'DESC');
        $this->db->limit(1);
        $last_row = $this->db->get('tb_identitas')->row();

        // 2. Kalau ada datanya, baru update berdasarkan ID tersebut
        if ($last_row) {
            $this->db->where('web_id', $last_row->web_id);
            return $this->db->update('tb_identitas', $data);
        }

        return false; // Balikin false kalau tabel kosong
    }
}