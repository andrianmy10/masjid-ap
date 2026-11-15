<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_login extends CI_Model {

    // Asumsi nama tabel kamu adalah 'users'
    private $table = 'tb_users';

    public function __construct()
    {
        parent::__construct();
        $this->load->database(); // Load database
    }

    /**
     * Cek user berdasarkan username
     *
     * @param string $username
     * @return object|null
     */
    public function check_user($username)
    {
        $this->db->where('username', $username);
        $query = $this->db->get($this->table); // SELECT * FROM users WHERE username = $username

        // row() mengembalikan 1 baris hasil sebagai object
        // Jika tidak ada, mengembalikan NULL
        return $query->row(); 
    }

}
