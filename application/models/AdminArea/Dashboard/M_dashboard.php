<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model {

    /**
     * Mengambil jumlah total baris (count) dari empat tabel yang berbeda.
     *
     * @return array Array asosiatif berisi total count dari setiap tabel.
     */
    public function getCountAll()
    {
        $data = array();

        $data['article_count'] = $this->db->count_all_results('list_article');
        $data['user_count'] = $this->db->count_all_results('tb_users');
        $data['program_count'] = $this->db->count_all_results('tb_program');
        $data['sponsor_count'] = $this->db->count_all_results('tb_sponsor');

        return $data;
    }

    public function getTop5Artikel()
    {
        $this->db->select('judul, count_view'); // Ambil judul dan jumlah view
        $this->db->order_by('count_view', 'DESC'); // Urutkan dari yang terbesar
        $this->db->limit(5); // Cuma ambil 5 biji
        return $this->db->get('list_article')->result();
    }

}