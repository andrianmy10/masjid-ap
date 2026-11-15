<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class File_upload extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load library yang dibutuhkan
        $this->load->library('upload');
        $this->load->library('google_drive'); // Memuat Library Google Drive kita
        $this->load->helper(array('form', 'url'));
    }

    // Fungsi untuk menampilkan form upload (diakses via /file_upload/ atau route yang kamu buat)
    public function index() {
        $this->load->view('upload_form'); 
    }

    // Fungsi utama untuk menangani proses upload
    public function do_upload() {
        // Konfigurasi Upload CI3 (upload sementara ke folder 'uploads' di root CI3)
        $config['upload_path']   = './uploads/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp'; // Pastikan ini sesuai dengan kebutuhanmu
        $config['max_size']      = 5000; // 5MB max
        
        // Pastikan folder 'uploads' sudah ada di root CI3
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->upload->initialize($config);

        if ( ! $this->upload->do_upload('userfile')) { // 'userfile' adalah nama field di form
            // Upload ke server gagal
            $error = array('error' => $this->upload->display_errors());
            $this->load->view('upload_form', $error);
        } else {
            // Upload ke server berhasil. Data file sementara:
            $file_data = $this->upload->data();
            $file_path = $file_data['full_path'];

            // Panggil fungsi upload ke Google Drive
            $drive_file_id = $this->google_drive->upload_file(
                $file_path,
                $file_data['file_name'],
                $file_data['file_type']
            );

            // Hapus file sementara di server setelah berhasil di-upload ke Drive
            unlink($file_path);

            if ($drive_file_id) {
                // 1. Sukses mendapatkan File ID
                
                // 2. Buat URL Thumbnail sesuai permintaanmu
                $thumbnail_url = 'https://drive.google.com/thumbnail?id=' . $drive_file_id . '&sz=w1000';

                // 3. Simpan ke Database (Contoh, kamu harus implementasi Model sendiri)
                /*
                $this->load->model('image_model');
                $this->image_model->save_image_url($thumbnail_url); 
                */

                $data = array(
                    'upload_data'   => $file_data, 
                    'drive_id'      => $drive_file_id, 
                    'thumbnail_url' => $thumbnail_url,
                    'message'       => 'Upload SUKSES dan URL Thumbnail Siap Disimpan ke DB!'
                );
                
                $this->load->view('upload_success', $data);
                
            } else {
                // Upload ke Drive GAGAL (Cek application/logs/ untuk detail API error)
                $error = array('error' => 'Upload ke Google Drive Gagal. Cek log.');
                $this->load->view('upload_form', $error);
            }
        }
    }
}