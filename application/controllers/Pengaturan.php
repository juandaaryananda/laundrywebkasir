<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi Session Login
        if(empty($this->session->userdata('email'))){ 
            redirect('login'); 
        }
    }

    public function index() {
        $data['judul'] = 'Pengaturan Pembayaran';
        
        // Ambil data banyak bank dari tabel baru
        $data['rekening'] = $this->db->get('tbl_bank')->result_array();
        
        // Ambil data QRIS tunggal toko dari tabel lama (id 1)
        $data['qris'] = $this->db->get_where('pengaturan_pembayaran', ['id' => 1])->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('pengaturan/index', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // MODULE ENGINE: KELOLA MULTI REKENING BANK
    // ==========================================

    public function tambah_bank() {
        $data = [
            'nama_bank'   => $this->input->post('nama_bank'),
            'no_rekening' => $this->input->post('no_rekening'),
            'atas_nama'   => $this->input->post('atas_nama')
        ];

        $this->db->insert('tbl_bank', $data);
        $this->session->set_flashdata('flash', 'ditambahkan');
        redirect('pengaturan');
    }

    public function edit_bank($id) {
        $data = [
            'nama_bank'   => $this->input->post('nama_bank'),
            'no_rekening' => $this->input->post('no_rekening'),
            'atas_nama'   => $this->input->post('atas_nama')
        ];

        $this->db->where('id_bank', $id);
        $this->db->update('tbl_bank', $data);
        $this->session->set_flashdata('flash', 'diubah');
        redirect('pengaturan');
    }

    public function hapus_bank($id) {
        $this->db->where('id_bank', $id);
        $this->db->delete('tbl_bank');
        $this->session->set_flashdata('flash', 'dihapus');
        redirect('pengaturan');
    }

    // ==========================================
    // MODULE ENGINE: UPDATE BARCODE QRIS TOKO
    // ==========================================

    public function update_qris() {
        $pembayaran = $this->db->get_where('pengaturan_pembayaran', ['id' => 1])->row_array();
        $update_data = [];

        // Logika taktis: hanya upload jika admin memilih berkas gambar baru
        if (!empty($_FILES['qr_image']['name'])) {
            $config['upload_path']   = './assets/Images/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048; // Batasi maksimal 2MB
            $config['file_name']     = 'qris_' . time(); // Rename timestamp otomatis

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('qr_image')) {
                // Hapus berkas gambar QRIS lama dari folder assets biar hosting bersih
                $gambar_lama = $pembayaran['qr_image'];
                if ($gambar_lama && file_exists('./assets/Images/' . $gambar_lama)) {
                    @unlink('./assets/Images/' . $gambar_lama);
                }
                
                $update_data['qr_image'] = $this->upload->data('file_name');
                
                // Jalankan query update data gambar QRIS ke database
                $this->db->where('id', 1);
                $this->db->update('pengaturan_pembayaran', $update_data);
                $this->session->set_flashdata('flash', 'diubah');
            } else {
                // Flashdata kustom jika upload berkas ditolak/gagal
                $this->session->set_flashdata('flash', 'gagal upload foto: ' . $this->upload->display_errors('',''));
            }
        } else {
            $this->session->set_flashdata('flash', 'tidak ada perubahan berkas');
        }

        redirect('pengaturan');
    }
}