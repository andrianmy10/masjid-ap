<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_artikel extends CI_Model {

    private $table = 'list_article'; // nama tabel di database

    public function get_all()
    {
        $this->db->select($this->table . '.*, tb_program.nama');
        $this->db->join('tb_program', 'tb_program.prog_id = ' . $this->table . '.prog_id', 'left');
        $this->db->order_by($this->table . '.ts', 'DESC');

        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['art_id' => $id])->row();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id(); 
    }

    public function update($id, $data)
    {
        return $this->db->where('art_id', $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('art_id', $id)->delete($this->table);
    }

    public function get_slider()
    {
        return $this->db
            ->order_by('art_id', 'DESC')
            ->limit(3)
            ->get($this->table)
            ->result();
    }

    public function get_all_paginated($limit, $offset)
    {
        $this->db->order_by('art_id', 'DESC');
        return $this->db->get($this->table, $limit, $offset)->result();
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function get_popular($limit = 8)
    {
        $this->db->order_by('count_view', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result();
    }

    public function update_views($id)
    {
        $this->db->set('count_view', 'count_view + 1', FALSE);
        $this->db->where('art_id', $id);
        $this->db->update($this->table);
    }

    
    public function get_categories_by_ids($ids)
    {
        if (empty($ids)) return [];

        $this->db->where_in('cat_id', $ids);
        $query = $this->db->get('cat_article');
        return $query->result();
    }

    public function get_by_id_for_article($id)
    {
        $artikel = $this->db->get_where($this->table, ['art_id' => $id])->row();

        if ($artikel && !empty($artikel->cat_id)) {
            $cat_ids = json_decode($artikel->cat_id, true);
            if (is_array($cat_ids)) {
                $artikel->categories = $this->get_categories_by_ids($cat_ids);
            } else {
                $artikel->categories = [];
            }
        } else {
            $artikel->categories = [];
        }

        return $artikel;
    }


    public function get_comments_by_article($art_id)
    {
        return $this->db
            ->order_by('ts', 'DESC')
            ->get_where('comm_article', ['art_id' => $art_id])
            ->result();
    }



    public function count_comments_by_article($art_id)
    {
        return $this->db
            ->where('art_id', $art_id)
            ->count_all_results('comm_article');
    }

    public function get_latest()
    {
        return $this->db
            ->order_by('art_id', 'DESC')
            ->limit(1)
            ->get($this->table)
            ->row();
    }

    public function get_latest_articles($limit = 4)
    {
        return $this->db
            ->order_by('art_id', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result();
    }

    public function get_most_viewed_except($current_id, $limit = 2)
    {
        return $this->db
            ->where('art_id !=', $current_id)
            ->order_by('count_view', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result();
    }

    // 1. Ambil semua komentar berdasarkan ID Artikel
    public function getCommentsByArtikel() {
        $art_id = $this->input->post('art_id');
        // Join biar rapi, atau select biasa aja
        // Asumsi tabel: comm_article (com_id, nama, komentar, art_id, ts)
        $this->db->order_by('ts', 'DESC');
        $data = $this->db->get_where('comm_article', ['art_id' => $art_id])->result();
        
        echo json_encode($data);
    }

    // 2. Hapus Komentar
    public function deleteComment() {
        $com_id = $this->input->post('com_id');
        $this->db->where('com_id', $com_id);
        $del = $this->db->delete('comm_article');
        
        echo json_encode(['status' => $del]);
    }

    // 3. Edit Komentar
    public function updateComment() {
        $com_id = $this->input->post('com_id');
        $komentar = $this->input->post('komentar'); // Isi komentar baru
        
        $this->db->where('com_id', $com_id);
        $upd = $this->db->update('comm_article', ['komentar' => $komentar]);
        
        echo json_encode(['status' => $upd]);
    }

    public function count_by_program($program_id)
    {
        $this->db->where('prog_id', $program_id); // Sesuaikan nama kolom: prog_id / cat_id
        return $this->db->count_all_results($this->table);
    }

    // Ambil list artikel berdasarkan Program ID (Dengan Limit & Offset)
    public function get_article_by_program($program_id, $limit, $start)
    {
        $this->db->where('prog_id', $program_id); // Sesuaikan nama kolom
        $this->db->order_by('ts', 'DESC'); // Urutkan dari yang terbaru
        $this->db->limit($limit, $start);
        return $this->db->get($this->table)->result();
    }

    public function getNamaProgramByArtikel($art_id)
    {
        $this->db->select('tb_program.*'); 
        $this->db->from('list_article');
        $this->db->join('tb_program', 'tb_program.prog_id = list_article.prog_id', 'left');
        $this->db->where('list_article.art_id', $art_id);
        
        return $this->db->get()->row(); 
    }
    
    public function get_artikel_by_id($ids)
    {
        if (empty($ids)) return [];

        $this->db->where_in('art_id', $ids);
        $query = $this->db->get('list_article');
        return $query->result();
    }

    /* ========================================
       FUNGSI UNTUK MEDIA / FOTO KONTEN ARTIKEL 
       ======================================== */
    public function insert_batch_media($data)
    {
        return $this->db->insert_batch('art_media', $data); // Simpan banyak data sekaligus
    }

    public function get_media_by_article($art_id)
    {
        return $this->db->get_where('art_media', ['art_id' => $art_id])->result();
    }

    public function delete_media($med_id)
    {
        return $this->db->where('med_id', $med_id)->delete('art_media');
    }
    
}
