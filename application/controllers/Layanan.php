<?php

class Layanan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Proteksi halaman, wajib login
        if(empty($this->session->userdata('email'))){
            redirect('login');
        }
        $this->load->model('Layanan_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['judul'] = 'Kelola Layanan Laundry';
        $data['layanan'] = $this->Layanan_model->getAllLayanan();

        // Aturan Validasi input tambah data
        $this->form_validation->set_rules('nama_layanan', 'Nama Layanan', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('layanan/index', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Layanan_model->tambahDataLayanan();
            $this->session->set_flashdata('flash', 'ditambahkan');
            redirect('layanan');
        }
    }

    public function ubah($id)
    {
        $this->Layanan_model->ubahDataLayanan($id);
        $this->session->set_flashdata('flash', 'diubah');
        redirect('layanan');
    }

    public function hapus($id)
    {
        $this->Layanan_model->hapusDataLayanan($id);
        $this->session->set_flashdata('flash', 'dihapus');
        redirect('layanan');
    }
}