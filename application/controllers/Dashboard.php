<?php
class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Kamu bisa meload model di sini jika nanti diperlukan
    }

    public function index()
    {
        // Pastikan user sudah login
        if(empty($this->session->userdata('email'))){
            redirect('login');
        }

        $data['judul'] = 'Dashboard Laundry';

        // 1. Hitung Total Pelanggan Terdaftar
        $data['jumlahPelanggan'] = $this->db->count_all('pelanggan');

        // 2. Hitung Total Pemasukan dari Transaksi yang Sudah 'Lunas'
        $this->db->select_sum('total_harga');
        $this->db->where('status_bayar', 'Lunas');
        $this->db->where('is_deleted', 0);
        $query_pemasukan = $this->db->get('transaksi')->row_array();
        $data['totalPemasukan'] = $query_pemasukan['total_harga'] ? $query_pemasukan['total_harga'] : 0;

        // =========================================================================
        // BARU: Query mengambil data Layanan Terlaris untuk Chart Donut
        // Membaca jenis layanan dan menghitung berapa kali layanan itu dipesan
        // =========================================================================
        $this->db->select('layanan, COUNT(*) as total');
        $this->db->from('transaksi');
        $this->db->where('is_deleted', 0);
        $this->db->group_by('layanan');
        $this->db->order_by('total', 'DESC');
        $data['layanan_terlaris'] = $this->db->get()->result_array();
        // =========================================================================

        // Panggil view dashboard kamu
        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data); 
        $this->load->view('templates/footer');
    }
    

}