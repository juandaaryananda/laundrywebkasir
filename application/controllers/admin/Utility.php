<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Perhatikan letak filenya harus di application/controllers/admin/Utility.php
class Utility extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Validasi login kasir/admin
        if(empty($this->session->userdata('email'))){
            redirect('login');
        }
    }

    // Fungsi membuka halaman utama backup
    public function index()
    {
        $data['judul'] = 'Maju Laundry - Backup Database';
        
        $this->load->view('templates/header', $data);
        $this->load->view('admin/backup_view', $data);
        $this->load->view('templates/footer');
    }

    // Fungsi mengeksekusi download database zip
    public function proses_backup()
    {
        // Load utility database CI3
        $this->load->dbutil();

        $prefs = array(
            'format'   => 'zip',
            'filename' => 'db_maju_laundry_' . date('Y-m-d_H-i-s') . '.sql',
        );

        $backup = $this->dbutil->backup($prefs);
        $file_name = 'backup_db_laundry_' . date('Y-m-d_H-i-s') . '.zip';

        // Panggil helper download
        $this->load->helper('download');
        
        // Eksekusi download langsung ke browser
        force_download($file_name, $backup);
    }
}