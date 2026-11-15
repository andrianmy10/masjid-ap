<?php
class M_sponsor extends CI_Model {

    // Sesuaikan nama tabel jika perlu
    private $table = 'tb_sponsor'; 
    private $user_table = 'tb_users'; 

    public function get_all()
    {
        $this->db->select('
            tb_sponsor.*, 
            tb_users.nama as nama_user 
        ');
        $this->db->from($this->table);
        $this->db->join(
            $this->user_table, 
            'tb_sponsor.userinput = tb_users.usr_id', 
            'left'
        );
        $this->db->order_by('tb_sponsor.ts', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
    
    public function update($id, $data)
    {
        $this->db->where('sponsor_id', $id);
        return $this->db->update($this->table, $data);
    }
    
    public function delete($id)
    {
        $this->db->where('sponsor_id', $id);
        return $this->db->delete($this->table);
    }
    
    public function get_by_id($id)
    {
        $this->db->where('sponsor_id', $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }
}