<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CompanyProfile extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load library & helper
        $this->load->library(['session', 'pagination']);
        $this->load->helper(['url', 'text']);
        $this->load->database();

        // Load model
        $this->load->model('AdminArea/Artikel/M_artikel');
        $this->load->model('AdminArea/Program/M_program');
        $this->load->model('AdminArea/Sponsor/M_sponsor');
        $this->load->model('AdminArea/Website/M_website');
    }

    // ======================
    // ====== HOME PAGE =====
    // ======================
    public function index()
    {   
        // Optimasi: Panggil ini SEKALI saja, lalu pakai variabelnya
        $identitas = $this->M_website->getIdentitas(); 

        $data = [
            'title'           => 'Beranda Utama | ' . $identitas->nama_masjid, 
            'highlight'       => $this->M_artikel->get_latest(),
            'latest_articles' => $this->M_artikel->get_latest_articles(4),
            'sponsor'         => $this->M_sponsor->get_all(),
            'program'         => $this->M_program->get_all(),
            'identitas'       => $identitas
        ];

        // PERBAIKAN DI SINI:
        // Tambahkan variabel $data ke parameter kedua di SEMUA view
        $this->load->view('CompanyProfile/LandingPage/header.php', $data);
        $this->load->view('CompanyProfile/LandingPage/landingpage.php', $data); // <--- INI PENTING
        $this->load->view('CompanyProfile/LandingPage/footer.php', $data);      // <--- INI JUGA PENTING
        error_reporting(0);
    }

    // ======================
    // ====== LIST ARTIKEL ==
    // ======================
    public function listartikel()
    {
        // Konfigurasi Pagination
        $config['base_url'] = base_url('CompanyProfile/listartikel');
        $config['total_rows'] = $this->M_artikel->count_all();
        $config['per_page'] = 8;
        $config['uri_segment'] = 3;

        $identitas = $this->M_website->getIdentitas(); 

        // Bootstrap 5 Pagination Styling
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close'] = '</span></li>';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close'] = '</span></li>';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close'] = '</span></li>';

        $this->pagination->initialize($config);

        // Ambil data artikel
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['artikel'] = $this->M_artikel->get_all_paginated($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();

        // Data tambahan
        $data = [
            'title' => 'Daftar Artikel | '. $identitas->nama_masjid,
            'artikel_populer' => $this->M_artikel->get_popular(8),
            'identitas' => $identitas
        ];

        
        $data['artikel_slider'] = $this->M_artikel->get_slider();

        // Load view
        $this->load->view('CompanyProfile/ListArtikel/listartikel.php', $data);
    }

    public function ajax_listartikel()
    {
        $limit = 8;
        $page = $this->input->get('page');
        $offset = ($page) ? ($page - 1) * $limit : 0;

        $data['artikel'] = $this->M_artikel->get_all_paginated($limit, $offset);
        $data['total'] = $this->M_artikel->count_all();
        $data['limit'] = $limit;
        $data['page'] = $page ? $page : 1;

        // kirim balik sebagai JSON (HTML potongan + data paging)
        $response = [
            'html' => $this->load->view('CompanyProfile/ListArtikel/_artikel_list', $data, TRUE),
            'total' => $data['total']
        ];

        echo json_encode($response);
    }

    // ======================
    // ===== DETAIL ARTIKEL =
    // ======================
    public function detailartikel($id = null)
    {
        if (!$id) {
            show_404();
            return;
        }
        $identitas = $this->M_website->getIdentitas(); 
        // Ambil artikel + kategori
        $artikel = $this->M_artikel->get_by_id_for_article($id);

        if (!$artikel) {
            show_404();
            return;
        }

        // Update jumlah view
        $this->M_artikel->update_views($id);

        $most_viewed = $this->M_artikel->get_most_viewed_except($artikel->art_id, 2);
        $foto_galeri = $this->M_artikel->get_media_by_article($id);

        // ----------------------------------------
        // 🔥 Siapkan data ke view
        // ----------------------------------------
        $data = [
            'title' => $artikel->judul . ' | ' . $identitas->nama_masjid,
            'artikel' => $artikel,
            'foto_galeri' => $foto_galeri, // <--- MASUKIN KE SINI
            'artikel_populer' => $this->M_artikel->get_popular(5),
            'komentar' => $this->M_artikel->get_comments_by_article($id),
            'jumlah_komentar' => $this->M_artikel->count_comments_by_article($id),
            'identitas' => $identitas,
            'most_viewed' => $most_viewed,
            'program'=> $this->M_artikel->getNamaProgramByArtikel($id)
        ];

        $this->load->view('CompanyProfile/DetailArtikel/header.php', $data);
        $this->load->view('CompanyProfile/DetailArtikel/detailartikel.php', $data);
        $this->load->view('CompanyProfile/DetailArtikel/footer.php');
    }


    public function submitKomentar()
    {
        $nama = $this->input->post('name');
        $komentar = $this->input->post('comment');
        $art_id = $this->input->post('art_id');

        if (!$art_id) {
            show_404();
            return;
        }

        $data = [
            'nama' => $nama,
            'komentar' => $komentar,
            'art_id' => $art_id,
            'ts' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('comm_article', $data);

        $this->session->set_flashdata('success', 'Komentar berhasil ditambahkan.');
        redirect('CompanyProfile/detailartikel/' . $art_id);
    }

    public function detailprogram($id_program = null, $start = 0)
    {
        // 1. Cek ID Program
        if ($id_program == null) {
            redirect('CompanyProfile'); 
        }

        $detail_program = $this->M_program->get_by_id($id_program);
        $identitas = $this->M_website->getIdentitas();

        if (!$detail_program) {
            show_404();
        }

        $config['base_url'] = base_url('companyprofile/detailprogram/' . $id_program);
        // Hitung total artikel KHUSUS program ini
        $config['total_rows'] = $this->M_artikel->count_by_program($id_program); 
        $config['per_page'] = 8; // Mau nampilin berapa artikel per halaman?
        $config['uri_segment'] = 4; // segmen ke-4: companyprofile/detailprogram/ID/HALAMAN

        $config['full_tag_open']    = '<nav aria-label="Page navigation"><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav>';
        
        $config['first_link']       = 'First';
        $config['first_tag_open']   = '<li class="page-item">';
        $config['first_tag_close']  = '</li>';
        
        $config['last_link']        = 'Last';
        $config['last_tag_open']    = '<li class="page-item">';
        $config['last_tag_close']   = '</li>';
        
        $config['next_link']        = '&raquo;';
        $config['next_tag_open']    = '<li class="page-item">';
        $config['next_tag_close']   = '</li>';
        
        $config['prev_link']        = '&laquo;';
        $config['prev_tag_open']    = '<li class="page-item">';
        $config['prev_tag_close']   = '</li>';
        
        $config['cur_tag_open']     = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close']    = '</a></li>';
        
        $config['num_tag_open']     = '<li class="page-item">';
        $config['num_tag_close']    = '</li>';
        
        $config['attributes']       = array('class' => 'page-link'); // Class buat <a>

        $this->pagination->initialize($config);

        // 5. Ambil Data Artikel (Filtered by Program ID)
        $artikel_terkait = $this->M_artikel->get_article_by_program($id_program, $config['per_page'], $start);

        // 6. Siapkan Data untuk View
        $data = [
            'title'              => $detail_program->nama . ' | Masjid Asih Putera',
            'identitas'          => $this->M_website->getIdentitas(),
            'program'            => $detail_program,
            'artikel_by_program' => $artikel_terkait,
            'pagination_links'   => $this->pagination->create_links()
        ];

        $this->load->view('CompanyProfile/ListArtikel/ByProgram/listbyprogram.php', $data);
    }

}
