<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Struk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Transaksi_model'); // pastikan ada model transaksi
    }

    public function cetak($id_transaksi) {
        $data['transaksi'] = $this->Transaksi_model->getTransaksiById($id_transaksi);

        if (!$data['transaksi']) {
            show_404();
        }

        $this->load->view('struk_cetak', $data); // view struk
    }
}
