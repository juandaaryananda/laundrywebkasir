<?php
class Riwayat extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Transaksi_model');

    }

    public function index()
    {
        $data['judul'] = 'Riwayat Transaksi';

        // ambil transaksi yang sudah selesai
        $data['riwayat'] = $this->Transaksi_model->getRiwayat();

        $this->load->view('templates/header', $data);
        $this->load->view('riwayat/index', $data);
        $this->load->view('templates/footer');
    }
}
