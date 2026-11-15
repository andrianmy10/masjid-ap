<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_program extends CI_Model {

    // DIUBAH: Nama tabel disesuaikan
    private $table = 'tb_program'; 
    
    // Nama tabel user Anda (sudah benar)
    private $user_table = 'tb_users'; 

    public function get_all()
    {
        $this->db->select('
            tb_program.*, 
            tb_users.nama as nama_user 
        '); // DIUBAH: dari program.*
        
        $this->db->from($this->table); // Ini akan memanggil 'tb_program'
        
        // DIUBAH: Kondisi JOIN sekarang menggunakan 'tb_program.userinput'
        $this->db->join(
            $this->user_table, 
            'tb_program.userinput = tb_users.usr_id', 
            'left'
        );
        
        $this->db->order_by('tb_program.ts', 'DESC'); // DIUBAH: Menjadi tb_program.ts
        
        $query = $this->db->get();
        return $query->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['prog_id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('prog_id', $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where('prog_id', $id)->delete($this->table);
    }
    
}
