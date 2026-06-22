<?php

class Pelanggan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pelanggan_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        // Cek login
        if(empty($this->session->userdata('email'))){
            redirect('login');
        }

        $data['judul'] = 'Halaman Pelanggan';
        $data['pelanggan'] = $this->Pelanggan_model->getAllPelanggan();

        // Search
        if($this->input->post('keyword')){
            $data['pelanggan'] = $this->Pelanggan_model->cariDataPelanggan();
        }

        // Validasi
        $this->form_validation->set_rules('nama','Nama','required',[
            'required' => 'Nama wajib diisi'
        ]);

        $this->form_validation->set_rules('nohp','No HP','required',[
            'required' => 'No HP wajib diisi'
        ]);

        $this->form_validation->set_rules('alamat','Alamat','required',[
            'required' => 'Alamat wajib diisi'
        ]);

        if ($this->form_validation->run() == FALSE){

            $this->load->view('templates/header', $data);
            $this->load->view('pelanggan/index', $data);
            $this->load->view('templates/footer');

        } else {

            // 🔥 Gunakan model (lebih rapi)
            $this->Pelanggan_model->tambahDataPelanggan();

            $this->session->set_flashdata('flash', 'ditambahkan');
            redirect('pelanggan');
        }
    }

    public function ubah()
    {
        $this->Pelanggan_model->ubahDataPelanggan();
        $this->session->set_flashdata('flash', 'diubah');
        redirect('pelanggan');
    }

    public function hapus($id)
    {
        $this->Pelanggan_model->hapusDataPelanggan($id);
        $this->session->set_flashdata('flash', 'dihapus');
        redirect('pelanggan');
    }

  // =========================================================================
    // FITUR PUBLIK (Halaman Depan Cek Status)
    // =========================================================================
    
    public function cek_status()
    {
        $data['judul'] = "Cek Status Laundry | Maju Laundry";
        
        // 🌟 KUNCI UTAMA: Ambil data master layanan dari database agar muncul di card harga
        $data['layanan_master'] = $this->db->get('layanan')->result_array(); 
        // Note: Jika di DB kamu nama tabelnya pakai tbl_ (misal: tbl_layanan), ubah tulisan 'layanan' di atas ya!
        
        $this->load->view('templates/header_guest', $data); 
        $this->load->view('cek/cek_status', $data);
        $this->load->view('templates/footer');
    }

    public function cari_status()
    {
        $data['judul'] = 'Cek Status Laundry'; 
        $keyword = $this->input->get('keyword');

        // 🌟 KUNCI KEDUA: Panggil juga di sini agar daftar harga tidak hilang saat pelanggan klik tombol 'Cari Data'
        $data['layanan_master'] = $this->db->get('layanan')->result_array();

        $this->db->select('transaksi.*, pelanggan.nama');
        $this->db->from('transaksi');
        $this->db->join('pelanggan', 'pelanggan.id = transaksi.id_pelanggan');

        $this->db->group_start();
        $this->db->like('pelanggan.nama', $keyword);
        $this->db->or_like('transaksi.id', $keyword);
        $this->db->group_end();

        $this->db->where('transaksi.is_deleted', 0);
        $data['hasil'] = $this->db->get()->result();

        $this->load->view('templates/header_guest', $data); 
        $this->load->view('cek/cek_status', $data);
        $this->load->view('templates/footer');
    }




}




