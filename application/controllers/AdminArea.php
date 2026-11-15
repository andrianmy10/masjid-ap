<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminArea extends CI_Controller {

    const FOTO_ARTIKEL_FOLDER_ID = '1LYYf4XeJl-YoALk08JIRLz7Bnou8zCPq'; 
    const VIDEO_ARTIKEL_FOLDER_ID = '1d9jE6y6iGsmWiOkGs2IGD9_wU73ETVmC';
    const SPONSOR_FOLDER_ID = '1zTV01_3JN8gm_GwDzIaIoOrDEfieHTnU';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->library('upload');
        $this->load->library('google_drive'); // Memuat Library Google Drive kita
        $this->load->helper(array('form', 'url'));
        
        // Load model
        $this->load->model('AdminArea/Login/m_login');
        $this->load->model('AdminArea/Users/m_user');
        $this->load->model('AdminArea/Artikel/m_artikel');
        $this->load->model('AdminArea/Kategori/m_kategori');
        $this->load->model('AdminArea/Program/m_program');
        $this->load->model('AdminArea/Sponsor/m_sponsor');
        $this->load->model('AdminArea/Dashboard/M_dashboard');
        $this->load->model('AdminArea/Website/M_website');
    }

    public function index()
    {
        if($this->session->userdata('isLoggedIn')){
            redirect('AdminArea/dashboard');
        }

        $identitas = $this->M_website->getIdentitas();
        $data = [
            'title' => 'Login | '. $identitas->nama_masjid,
            'identitas' => $identitas
        ];

        $this->load->view('AdminArea/Login/header.php', $data);
        $this->load->view('AdminArea/Login/login.php'); 
        $this->load->view('AdminArea/Login/footer.php');
    }

    
    public function login_process()
    {
        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        $this->form_validation->set_message('required', '{field} wajib diisi.');

        if ($this->form_validation->run() == FALSE) {
            $data = ['title' => 'Login | Masjid Asih Putera'];
            $this->load->view('AdminArea/Login/header.php', $data);
            $this->load->view('AdminArea/Login/login.php'); 
            $this->load->view('AdminArea/Login/footer.php');
        } else {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password', TRUE);

            $user = $this->m_login->check_user($username);

            if ($user) {
                $isPasswordMatch = (md5($password) === $user->password); 
                
                if ($isPasswordMatch) {
                    $session_data = [
                        'usr_id'    => $user->usr_id,
                        'username'   => $user->username,
                        'nama' => $user->nama,
                        'isLoggedIn' => TRUE
                    ];
                    
                    $this->session->set_userdata($session_data);
                    
                    redirect('admin/dashboard');

                } else {
                    $this->session->set_flashdata('error', 'Password yang Anda masukkan salah.');
                    redirect('AdminArea');
                }

            } else {
                $this->session->set_flashdata('error', 'Username tidak ditemukan.');
                redirect('AdminArea');
            }
        }
    }

    public function dashboard()
    {
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }

        $counts = $this->M_dashboard->getCountAll();
        $top5Artikel = $this->M_dashboard->getTop5Artikel();

        $label_chart = [];
        $data_chart = [];

        foreach ($top5Artikel as $a) {
            $label_chart[] = $a->judul; // Masukin judul ke sumbu X
            $data_chart[] = $a->count_view;  // Masukin views ke sumbu Y
        }

        $identitas = $this->M_website->getIdentitas();
        $data = [
            'title' => 'Dashboard | '. $identitas->nama_masjid,
            'chart_labels' => json_encode($label_chart),
            'chart_data' => json_encode($data_chart),
            'identitas' =>  $identitas
        ];
        
        $data['total_articles'] = $counts['article_count'];
        $data['total_users']    = $counts['user_count'];
        $data['total_programs'] = $counts['program_count'];
        $data['total_sponsors'] = $counts['sponsor_count'];
        
        $this->load->view('AdminArea/Dashboard/header.php', $data);
        $this->load->view('AdminArea/Dashboard/sidebar.php');
        $this->load->view('AdminArea/Dashboard/dashboard.php', $data); 
        $this->load->view('AdminArea/Dashboard/footer.php');
    }

    /* Bagian Manage User */
    public function viewUser(){
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }
        $identitas = $this->M_website->getIdentitas();
        $data = ['title' => 'Manage User | '. $identitas->nama_masjid];
        $data['users'] = $this->m_user->get_all();
        $data ['identitas'] = $identitas;

        $this->load->view('AdminArea/Users/header.php', $data);
        $this->load->view('AdminArea/Users/sidebar.php');
        $this->load->view('AdminArea/Users/v_users.php'); 
        $this->load->view('AdminArea/Users/footer.php');
    }

    public function getUsers() {
        $users = $this->m_user->get_all();
        $data = [];
        $no = 1;
        foreach($users as $u) {
            $row = [];
            $row['no'] = '<div class="text-center">'.$no++.'</div>';
            $row['nama'] = htmlspecialchars($u->nama);
            $row['username'] = '<div class="text-center">'.htmlspecialchars($u->username).'</div>';

            // Ini yang bikin badge warna hijau/merah
            $row['status'] = $u->aktif 
                ? '<span class="badge bg-success rounded-pill">Aktif</span>' 
                : '<span class="badge bg-danger rounded-pill">Non-Aktif</span>';

            $row['aksi'] = '
                <button class="btn btn-sm btn-warning btnEdit" data-id="'.$u->usr_id.'">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger btnDelete" data-id="'.$u->usr_id.'">
                    <i class="bi bi-trash"></i>
                </button>
            ';
            $data[] = $row;
        }
        echo json_encode(['data' => $data]);
    }

    public function addEditUsers()
    {
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }

        $post = $this->input->post();
        $data = [
            'nama'     => $post['nama'],
            'username' => $post['username'],
            'aktif'    => $post['status']
        ];

        // Hash password jika diisi
        if(!empty($post['password'])){
            $data['password'] = md5($post['password']);
        }

        if(empty($post['user_id'])){
            // Tambah baru
            $insert = $this->m_user->insert($data);
            if($insert){
                $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan user.');
            }
        } else {
            $update = $this->m_user->update($post['user_id'], $data);
            if($update){
                $this->session->set_flashdata('success', 'User berhasil diupdate.');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate user.');
            }
        }

        redirect('AdminArea/viewUser');
    }

    public function getUser($id){
        $user = $this->m_user->get_by_id($id);
        echo json_encode($user);
    }

    public function deleteUser()
    {
        $id = $this->input->post('id');
        if ($this->m_user->delete($id)) {
            $this->session->set_flashdata('success', 'User berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus user.');
        }

        redirect ('AdminArea/viewUser');
    }
    /* End of Manage User */

    /* Bagian Manage Artikel */
    public function viewArtikel(){
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }
        
        $identitas = $this->M_website->getIdentitas();
        $data = [
            'title' => 'Manage Artikel | ' . $identitas->nama_masjid,
            'identitas' => $identitas
        ];

        $this->load->view('AdminArea/Artikel/header.php', $data);
        $this->load->view('AdminArea/Artikel/sidebar.php');
        $this->load->view('AdminArea/Artikel/v_artikel.php'); 
        $this->load->view('AdminArea/Artikel/footer.php');
    }

    // Di file application/controllers/Admin.php (atau nama controller lu)

    public function getArtikels() {
        $artikel = $this->m_artikel->get_all();
        $data = [];
        $no = 1;
        foreach($artikel as $u) {
            $row = [];
            $row['no'] = '<div class="text-center">'.$no++.'</div>';
            $row['judul'] = htmlspecialchars($u->judul);
            $row['deskripsi'] = '<div class="text-truncate" style="max-width:300px;">' . htmlspecialchars($u->deskripsi) . '</div>';
            $row['foto'] = '<div class="text-truncate" style="max-width:200px;">' . htmlspecialchars($u->foto) . '</div>';
            $row['nama_program'] = htmlspecialchars($u->nama);
            $row['count_view'] = htmlspecialchars($u->count_view);
            $row['ts'] = htmlspecialchars($u->ts);
            
            // --- UPDATE DI SINI ---
            $row['aksi'] = '
                <div class="d-flex gap-1 justify-content-center">
                    <button class="btn btn-sm btn-info text-white btnKomentar" data-id="'.$u->art_id.'" title="Kelola Komentar">
                        <i class="bi bi-chat-dots-fill"></i>
                    </button>
                    <button class="btn btn-sm btn-warning btnEdit" data-id="'.$u->art_id.'">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btnDelete" data-id="'.$u->art_id.'">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            ';
            $data[] = $row;
        }
        echo json_encode(['data' => $data]);
    }

    public function addEditArtikel() {

        // 1. Cek Sesi Login
        if (!$this->session->userdata('isLoggedIn')) {
            echo json_encode(['status' => false, 'message' => 'Anda harus login']);
            return;
        }

        $post   = $this->input->post();
        $art_id = $post['art_id'] ?? NULL;

        // 2. Data Awal Artikel
        $kategori_ids = json_decode($post['cat_id'] ?? '[]', true);

        $data = [
            'judul'     => $post['judul'],
            'deskripsi' => $post['deskripsi'],
            'cat_id'    => json_encode($kategori_ids),
            'prog_id'   => $post['prog_id'],
            'userinput' => $this->session->userdata('username'),
            'ts'        => date('Y-m-d H:i:s')
        ];

        // 3. Config Upload Lokal
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp|mp4|mkv|3gp|avi|mov';
        $config['max_size']      = 1048576; // 1GB

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }
        $this->upload->initialize($config);

        // 4. PROSES UPLOAD FOTO HEADER (SATUAN)
        if ($this->upload->do_upload('userfile')) {
            $file_data = $this->upload->data();
            $file_path = $file_data['full_path'];
            $file_mime = $file_data['file_type'];

            $target_folder_id = (strpos($file_mime, 'video/') !== FALSE) ? self::VIDEO_ARTIKEL_FOLDER_ID : self::FOTO_ARTIKEL_FOLDER_ID;
            $is_video = (strpos($file_mime, 'video/') !== FALSE);

            // Upload ke Google Drive
            $drive_file_id = $this->google_drive->upload_file($file_path, $file_data['file_name'], $file_mime, $target_folder_id);
            unlink($file_path); // Hapus file lokal

            if ($drive_file_id) {
                $this->google_drive->set_file_public($drive_file_id);
                $data['foto'] = $is_video ? "https://drive.google.com/file/d/" . $drive_file_id . "/preview" : "https://drive.google.com/thumbnail?id=" . $drive_file_id . "&sz=w1000";
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal upload file header ke Google Drive.']); return;
            }
        } else {
            // Jika gagal / gak ada file
            $error = $this->upload->display_errors('', '');
            if ($error != "You did not select a file to upload.") {
                echo json_encode(['status' => false, 'message' => 'Upload gagal: ' . $error]); return;
            }

            if (!empty($art_id)) {
                $artikel_lama = $this->m_artikel->get_artikel_by_id([$art_id]); // Perbaiki param karena lu bikin get_artikel_by_id pake where_in array
                $data['foto'] = !empty($artikel_lama) ? $artikel_lama[0]->foto : NULL;
            } else {
                $data['foto'] = NULL;
            }
        }

        // 5. INSERT / UPDATE KE list_article
        if (empty($art_id)) {
            $insert_id = $this->m_artikel->insert($data); 
            $art_id = $insert_id;
            $success = $insert_id ? true : false;
            $msg = $success ? 'Artikel berhasil ditambahkan.' : 'Gagal menambahkan artikel.';
        } else {
            $success = $this->m_artikel->update($art_id, $data);
            $msg = $success ? 'Artikel berhasil diupdate.' : 'Gagal mengupdate artikel.';
        }

        $deleted_media = $this->input->post('deleted_media');
        if (!empty($deleted_media) && is_array($deleted_media)) {
            foreach ($deleted_media as $med_id) {
                $this->m_artikel->delete_media($med_id); // Hapus dari database tb_art_media
            }
        }

        // =======================================================
        // 6. PROSES MULTIPLE UPLOAD FOTO KONTEN (Ke art_media)
        // =======================================================
        if ($success && !empty($_FILES['foto_galeri']['name'][0])) {
            $filesCount = count($_FILES['foto_galeri']['name']);
            $media_data = [];

            for ($i = 0; $i < $filesCount; $i++) {
                if (!empty($_FILES['foto_galeri']['name'][$i])) {
                    // Hack $_FILES buat CI3 multiple upload
                    $_FILES['file']['name']     = $_FILES['foto_galeri']['name'][$i];
                    $_FILES['file']['type']     = $_FILES['foto_galeri']['type'][$i];
                    $_FILES['file']['tmp_name'] = $_FILES['foto_galeri']['tmp_name'][$i];
                    $_FILES['file']['error']    = $_FILES['foto_galeri']['error'][$i];
                    $_FILES['file']['size']     = $_FILES['foto_galeri']['size'][$i];

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('file')) {
                        $gFile_data = $this->upload->data();
                        $gFile_path = $gFile_data['full_path'];
                        $gFile_mime = $gFile_data['file_type'];

                        // Upload gambar galeri ke Drive
                        $gDrive_file_id = $this->google_drive->upload_file($gFile_path, $gFile_data['file_name'], $gFile_mime, self::FOTO_ARTIKEL_FOLDER_ID);
                        unlink($gFile_path); 

                        if ($gDrive_file_id) {
                            $this->google_drive->set_file_public($gDrive_file_id);
                            $link_galeri_url = "https://drive.google.com/thumbnail?id=" . $gDrive_file_id . "&sz=w1000";

                            // Siapkan array buat insert batch
                            $media_data[] = [
                                'art_id'    => $art_id,
                                'url_media' => $link_galeri_url,
                                'userinput' => $this->session->userdata('username'),
                                'ts'        => date('Y-m-d H:i:s')
                            ];
                        }
                    }
                }
            }

            // Kalo array $media_data ada isinya, sikat insert ke database!
            if (!empty($media_data)) {
                $this->m_artikel->insert_batch_media($media_data);
            }
        }

        echo json_encode(['status' => $success, 'message' => $msg]);
    }


    public function getArtikel($id){
        $artikel = $this->m_artikel->get_by_id($id);
        
        // BARU: Ambil juga foto-foto galeri kontennya
        $artikel->media = $this->m_artikel->get_media_by_article($id);
        
        echo json_encode($artikel);
    }

    public function deleteArtikel(){
        $id = $this->input->post('id');
        if ($this->m_artikel->delete($id)) {
            $this->session->set_flashdata('success', 'Artikel berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus artikel.');
        }

        redirect ('AdminArea/viewArtikel');
    }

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
    /* End of Manage Artikel */

    /* Bagian Manage Program */
    public function viewProgram(){
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }
        $identitas = $this->M_website->getIdentitas();
        $data = ['title' => 'Manage Program | '. $identitas->nama_masjid];
        $data['programs'] = $this->m_program->get_all();
        $data['identitas'] = $identitas;

        $this->load->view('AdminArea/Program/header.php', $data);
        $this->load->view('AdminArea/Program/sidebar.php');
        $this->load->view('AdminArea/Program/v_program.php'); 
        $this->load->view('AdminArea/Program/footer.php');
    }

    public function addEditPrograms()
    {
        // 1. Cek Login
        if(!$this->session->userdata('isLoggedIn')){
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => 'Sesi Anda telah berakhir.']);
            return;
        }

        $post = $this->input->post();
        $prog_id = $post['prog_id'];
        $is_edit = !empty($prog_id);

        // 2. Siapkan Data (Hanya Text)
        // Pastikan key sebelah kiri sesuai nama kolom di database 'tb_program'
        $data = [
            'nama'      => $post['nama'],            // Input name="nama"
            'deskripsi' => $post['deskripsi_program'] // Input name="deskripsi_program"
        ];
        
        // 3. Eksekusi Insert / Update
        if (!$is_edit) {
            // --- MODE TAMBAH ---
            $data['userinput'] = $this->session->userdata('usr_id'); // Kolom user penginput
            $data['ts'] = date('Y-m-d H:i:s'); // Timestamp
            
            $insert = $this->m_program->insert($data);
            
            $status = $insert ? true : false;
            $msg = $insert ? "Program berhasil ditambahkan." : "Gagal menambahkan program.";
        } else {
            // --- MODE EDIT ---
            // Gak perlu update timestamp 'ts' kalau cuma edit data, kecuali ada kolom 'updated_at'
            
            $update = $this->m_program->update($prog_id, $data);
            
            $status = $update ? true : false;
            $msg = $update ? "Program berhasil diperbarui." : "Gagal memperbarui program.";
        }

        // 4. Return JSON
        header('Content-Type: application/json');
        echo json_encode(['status' => $status, 'message' => $msg]);
    }

    public function getProgram($id)
    {
        if(!$this->session->userdata('isLoggedIn')){
            header('Content-Type: application/json');
            echo json_encode(null);
            return;
        }
        
        $program = $this->m_program->get_by_id($id);
        header('Content-Type: application/json');
        echo json_encode($program);
    }
    
    public function deleteProgram()
    {
        if(!$this->session->userdata('isLoggedIn')){
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => 'Sesi Anda telah berakhir.']);
            return;
        }

        $id = $this->input->post('id');
        if ($this->m_program->delete($id)) { 
            $msg = 'Program berhasil dihapus.';
            $status = true;
        } else {
            $msg = 'Gagal menghapus program.';
            $status = false;
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => $status, 'message' => $msg]);
    }

    public function getPrograms() {
        $users = $this->m_user->get_all();
        $data = [];
        $no = 1;
        foreach($users as $u) {
            $row = [];
            $row['no'] = '<div class="text-center">'.$no++.'</div>';
            $row['nama'] = htmlspecialchars($u->nama);
            $row['username'] = '<div class="text-center">'.htmlspecialchars($u->username).'</div>';

            $row['status'] = $u->aktif 
                ? '<span class="badge bg-success rounded-pill">Aktif</span>' 
                : '<span class="badge bg-danger rounded-pill">Non-Aktif</span>';

            $row['aksi'] = '
                <button class="btn btn-sm btn-warning btnEdit" data-id="'.$u->usr_id.'">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger btnDelete" data-id="'.$u->usr_id.'">
                    <i class="bi bi-trash"></i>
                </button>
            ';
            $data[] = $row;
        }
        echo json_encode(['data' => $data]);
    }

    public function getProgramsList()
    {
        $data = $this->m_program->get_all(); 
        echo json_encode($data);
    }
    /* End of Manage Program */

    /* Bagian Manage Sponsor */
    public function viewSponsor(){
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }

        
        $identitas = $this->M_website->getIdentitas();
        // DIUBAH: Ambil data dari m_sponsor
        $data = ['title' => 'Manage Sponsor | '. $identitas->nama_masjid, 'identitas' => $identitas];
        $data['sponsors'] = $this->m_sponsor->get_all(); // Ambil data sponsor

        $this->load->view('AdminArea/Sponsor/header.php', $data);
        $this->load->view('AdminArea/Sponsor/sidebar.php');
        $this->load->view('AdminArea/Sponsor/v_sponsor.php', $data); // Kirim $data ke view
        $this->load->view('AdminArea/Sponsor/footer.php');
    }

    // BARU: Fungsi untuk tambah/edit sponsor (Copy dari program)
    public function addEditSponsors()
    {
        if(!$this->session->userdata('isLoggedIn')){
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => 'Sesi Anda telah berakhir.']);
            return;
        }

        $post = $_POST; 
        $is_edit = !empty($post['sponsor_id']);
        $logo_name = $post['old_logo'] ?? ''; // Ganti ke logo

        // 1. CEK JIKA ADA FILE BARU DIUPLOAD
        if (!empty($_FILES['logo']['name'])) { // Ganti ke logo
            
            $config['upload_path']   = './uploads/logo/'; // Ganti ke folder logo
            $config['allowed_types'] = 'gif|jpg|png|svg|jpeg';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;
            
            $this->upload->initialize($config);

            if ($this->upload->do_upload('logo')) { // Ganti ke logo
                $logo_name_baru = $this->upload->data('file_name');
                
                if ($is_edit && !empty($post['old_logo'])) {
                    @unlink('./uploads/logo/' . $post['old_logo']); // Hapus logo lama
                }
                
                $logo_name = $logo_name_baru;

            } else {
                $msg = $this->upload->display_errors('', '');
                header('Content-Type: application/json');
                echo json_encode(['status' => false, 'message' => $msg]);
                return; 
            }
        } 
        else if (!$is_edit && empty($logo_name)) { 
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => 'Anda harus memilih file logo untuk sponsor baru.']);
            return; 
        }
        
        // 3. PROSES SIMPAN DATA
        $data = [
            'nama' => $post['nama'],
            'logo' => $logo_name // Ganti ke logo
        ];
        
        if (!$is_edit) {
            // TAMBAH BARU
            $data['userinput'] = $this->session->userdata('usr_id');
            $data['ts'] = date('Y-m-d H:i:s');
            
            $insert = $this->m_sponsor->insert($data);
            $status = $insert ? true : false;
            $msg = $insert ? "Sponsor berhasil ditambahkan." : "Gagal menambahkan sponsor.";
        } else {
            // UPDATE (EDIT)
            $update = $this->m_sponsor->update($post['sponsor_id'], $data); // Ganti ke sponsor_id
            $status = $update ? true : false;
            $msg = $update ? "Sponsor berhasil diperbarui." : "Gagal memperbarui sponsor.";
        }

        header('Content-Type: application/json');
        echo json_encode(['status' => $status, 'message' => $msg]);
    }

    // BARU: Fungsi untuk mengambil data sponsor (untuk modal edit)
    public function getSponsor($id)
    {
        if(!$this->session->userdata('isLoggedIn')){
            header('Content-Type: application/json');
            echo json_encode(null);
            return;
        }
        
        $sponsor = $this->m_sponsor->get_by_id($id); 
        header('Content-Type: application/json');
        echo json_encode($sponsor);
    }
    
    // BARU: Fungsi untuk menghapus sponsor
    public function deleteSponsor()
    {
        if(!$this->session->userdata('isLoggedIn')){
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'message' => 'Sesi Anda telah berakhir.']);
            return;
        }

        $id = $this->input->post('id');
        if ($this->m_sponsor->delete($id)) {
            $msg = 'Sponsor berhasil dihapus.';
            $status = true;
        } else {
            $msg = 'Gagal menghapus sponsor.';
            $status = false;
        }
        
        header('Content-Type: application/json');
        echo json_encode(['status' => $status, 'message' => $msg]);
    }
    /* End of Manage Sponsor */

    /* Bagian Manage Kategori */
    public function viewKategori(){
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }

        // Membersihkan deklarasi data yang duplikat, hanya menggunakan satu.
        
        $identitas = $this->M_website->getIdentitas();
        $data = [
            'title' => 'Manage Kategori | '. $identitas->nama_masjid,
            'kategoris' => $this->m_kategori->get_all(),
            'identitas' => $identitas
        ]; 

        // Catatan: Saya asumsikan path view Anda adalah 'AdminArea/Kategori/...'
        $this->load->view('AdminArea/Kategori/header.php', $data);
        $this->load->view('AdminArea/Kategori/sidebar.php');
        $this->load->view('AdminArea/Kategori/v_kategori.php'); 
        $this->load->view('AdminArea/Kategori/footer.php');
    }

    // Fungsi ini menghasilkan JSON yang dibutuhkan DataTables
    public function getAllKategori() {
        // PENTING: Untuk penggunaan production, selalu tambahkan proteksi akses di sini!

        header('Content-Type: application/json'); // Penting untuk memastikan output adalah JSON
        
        $kategori = $this->m_kategori->get_all();
        $data = [];
        $no = 1;
        
        foreach($kategori as $u) {
            $row = [];
            $row['no'] = '<div class="text-center">'.$no++.'</div>';
            $row['nama'] = htmlspecialchars($u->nama);
            $row['ts'] = htmlspecialchars($u->ts);
            // MEMPERBAIKI data-id dari art_id menjadi cat_id
            $row['aksi'] = '
                <button class="btn btn-sm btn-warning btnEdit" data-id="'.$u->cat_id.'">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger btnDelete" data-id="'.$u->cat_id.'">
                    <i class="bi bi-trash"></i>
                </button>
            ';
            $data[] = $row;
        }
        
        echo json_encode(['data' => $data]);
        exit; // BARIS KRITIS: Menghentikan eksekusi untuk memastikan tidak ada output tambahan
    }
    
    public function getKategoris() {
        $search = $this->input->get('search');
        if($search){
            $kategori = $this->m_kategori->search($search);
        } else {
            $kategori = $this->m_kategori->get_all();
        }

        $data = [];
        foreach ($kategori as $u) {
            $data[] = [
                'id' => $u->cat_id,
                'text' => $u->nama
            ];
        }
        echo json_encode($data);
    }

    public function getKategoriById($id){
        $user = $this->m_kategori->get_by_id($id);
        echo json_encode($user);
    }

    public function addEditKategori()
    {
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }

        $post = $this->input->post();
        $data = [
            'nama' => $post['nama'],
            'ts'   => date('Y-m-d H:i:s') 
        ];


        if(empty($post['cat_id'])){
            // Tambah baru
            $insert = $this->m_kategori->insert($data);
            if($insert){
                $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan kategori.');
            }
        } else {
            $update = $this->m_kategori->update($post['cat_id'], $data);
            if($update){
                $this->session->set_flashdata('success', 'Kategori berhasil diupdate.');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate kategori.');
            }
        }

        redirect('AdminArea/viewKategori');
    }


    public function deleteKategori()
    {
        $id = $this->input->post('id');
        if ($this->m_kategori->delete($id)) {
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan kategori.');
        }

        redirect ('AdminArea/viewKategori');
    }

    
    /* End of Manage Kategori */

    /* Start of Manage Website */
    public function viewIdentitas(){
        if(!$this->session->userdata('isLoggedIn')){
            $this->session->set_flashdata('error', 'Anda harus login terlebih dahulu.');
            redirect('AdminArea');
        }
        
        $identitas = $this->M_website->getIdentitas();
        $data = [
            'title'   => 'Manage Website | ' . $identitas->nama_masjid,
            'website' => $identitas
        ]; 

        // Catatan: Saya asumsikan path view Anda adalah 'AdminArea/Kategori/...'
        $this->load->view('AdminArea/Website/header.php', $data);
        $this->load->view('AdminArea/Website/sidebar.php');
        $this->load->view('AdminArea/Website/v_website.php'); 
        $this->load->view('AdminArea/Website/footer.php');
    }

    public function customizeIdentitas()
    {
        // 1. Cek Login
        if (!$this->session->userdata('isLoggedIn')) {
            redirect('AdminArea');
        }

        // 2. Ambil Data Text
        $data = [
            'nama_masjid'    => $this->input->post('hero_title'),
            'uraian_singkat' => $this->input->post('hero_subtitle'),
            'tentang_masjid' => $this->input->post('tentang_masjid'),
            'nama_mitra'     => $this->input->post('nama_mitra'),
            'tentang_mitra'  => $this->input->post('tentang_mitra'),
            'footer_desc'     => $this->input->post('footer_desc'),
            'urL_web_utama' => $this->input->post('website_yayasan'),
            'no_telp'      => $this->input->post('no_telepon'),
            'alamat'          => $this->input->post('alamat'),
            'url_fb'   => $this->input->post('link_facebook'),
            'url_ig'  => $this->input->post('link_instagram')
        ];

        $uploadPath = FCPATH . 'assets/images/'; 

        // CEK: Apakah folder ini ada? Kalau tidak ada, BUAT SEKARANG!
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true); // Create recursive directory
        }

        // Konfigurasi Upload Dasar
        $config['upload_path']   = $uploadPath;
        $config['allowed_types'] = 'jpg|jpeg|png|svg|ico';
        $config['max_size']      = 20480; // 10MB
        $config['encrypt_name']  = TRUE;

        // Load library SATU KALI SAJA di awal
        $this->load->library('upload', $config);

        if (!empty($_FILES['website_logo']['name'])) {
            $this->upload->initialize($config); // Reset config
            if ($this->upload->do_upload('website_logo')) {
                $data['logo_masjid'] = $this->upload->data('file_name');
            } else {
                // Debugging: Biar tau errornya apa
                echo "Error Logo: " . $this->upload->display_errors(); 
                echo "<br>Path yang dicoba: " . $uploadPath;
                die(); 
            }
        }

        // --- B. Upload Icon ---
        if (!empty($_FILES['website_icon']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('website_icon')) {
                $data['website_icon'] = $this->upload->data('file_name');
            } else {
                echo "Error Icon: " . $this->upload->display_errors(); die();
            }
        }

        // --- C. Upload Hero Image ---
        if (!empty($_FILES['hero_img']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('hero_img')) {
                $data['hero_img'] = $this->upload->data('file_name');
            } else {
                echo "Error Hero: " . $this->upload->display_errors(); die();
            }
        }

        // --- D. Upload Foto Masjid ---
        if (!empty($_FILES['foto_masjid']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_masjid')) {
                $data['foto_masjid'] = $this->upload->data('file_name');
            } else {
                echo "Error Foto Masjid: " . $this->upload->display_errors(); die();
            }
        }

        // --- E. Upload Foto Mitra ---
        if (!empty($_FILES['foto_mitra']['name'])) {
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_mitra')) {
                $data['foto_mitra'] = $this->upload->data('file_name');
            } else {
                echo "Error Foto Mitra: " . $this->upload->display_errors(); die();
            }
        }

        // 3. Update Database
        $update = $this->M_website->updateIdentitas($data);

        if($update) {
            $this->session->set_flashdata('success', 'Data website berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui database.');
        }

        redirect('admin/identitas'); // Sesuaikan redirect ke controller kamu
    }
    /* End of Manage Website */

    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Anda berhasil logout.');
        redirect('login');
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
