<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Google_drive {

    // Email user yang akan di-impersonate (Domain-Wide Delegation)
    private $user_to_impersonate = 'masjid@asihputera.sch.id';

    protected $client;
    protected $service;

    public function __construct() 
    {
        // 1. Load Google API Client Library
        require_once APPPATH . 'third_party/google-api/vendor/autoload.php';

        // 2. Setup Google Client
        $this->client = new Google_Client();

        // 3. Load Service Account JSON
        $this->client->setAuthConfig(APPPATH . 'credentials/masjid-ap-478905-6628dbe48c91.json');

        // 🔑 4. Domain Wide Delegation (meniru user asli Drive)
        $this->client->setSubject($this->user_to_impersonate);

        // 5. Scope Drive penuh
        $this->client->setScopes(Google_Service_Drive::DRIVE);

        // 6. Init service
        $this->service = new Google_Service_Drive($this->client);
    }

    /**
     * Upload file ke Google Drive
     * @param string $file_path
     * @param string $file_name
     * @param string $mime_type
     * @param string|null $parent_folder_id
     * @return string|bool
     */
    public function upload_file($file_path, $file_name, $mime_type, $parent_folder_id = null)
    {
        try {
            $fileMetadata = new Google_Service_Drive_DriveFile([
                'name' => $file_name,
                'parents' => $parent_folder_id ? [$parent_folder_id] : []
            ]);

            $content = file_get_contents($file_path);

            $driveFile = $this->service->files->create(
                $fileMetadata,
                [
                    'data' => $content,
                    'mimeType' => $mime_type,
                    'uploadType' => 'media',
                    'fields' => 'id'
                ]
            );

            return $driveFile->id;

        } catch (Exception $e) {
            log_message('error', 'Google Drive Upload Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mengubah file menjadi PUBLIC
     * @param string $fileId
     * @return bool
     */
    public function set_file_public($fileId)
    {
        try {
            $permission = new Google_Service_Drive_Permission([
                'type' => 'anyone',
                'role' => 'reader'
            ]);

            $this->service->permissions->create($fileId, $permission, [
                'fields' => 'id',
                'supportsAllDrives' => true
            ]);

            return true;

        } catch (Exception $e) {
            log_message('error', 'Set Public Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate link foto / image yang stabil
     */
    public function generate_public_image_url($fileId)
    {
        return "https://drive.google.com/uc?export=view&id=" . $fileId;
    }
}
