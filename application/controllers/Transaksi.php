<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // 1. KUNCI PHP: Paksa interpreter PHP menggunakan zona waktu WIB
        date_default_timezone_set('Asia/Jakarta');
        
        // 2. KUNCI DATABASE: Paksa Server Database MySQL ikut menggunakan zona waktu WIB (+07:00)
        $this->db->query("SET time_zone = '+07:00'");
        
        $this->load->model('Transaksi_model');
        $this->load->model('Pelanggan_model');
        $this->load->library('form_validation');
        
        // 3. KUNCI UTAMA: Load Form Helper agar aman dari Crash Token CSRF di View
        $this->load->helper('form');
    }

    public function diambil($id)
    {
        $this->db->set('status_diambil', 'Ya'); 
        $this->db->where('id', $id);
        $this->db->update('transaksi');

        $this->session->set_flashdata('flash', 'Transaksi sudah diambil');
        redirect('transaksi/selesai_diambil');
    }

    public function ambil($id)
    {
        $this->db->set('status_ambil', 'Sudah Diambil');
        $this->db->where('id', $id);
        $this->db->update('transaksi');

        $this->session->set_flashdata('flash', 'Laundry sudah diambil!');
        $this->load->helper('aktivitas');
catat_log("Menyerahkan cucian nota #TRX-" . $id . " ke pelanggan (Status: Sudah Diambil)");
        redirect('transaksi'); 
    }

    public function selesai_diambil()
    {
        $data['judul'] = 'Transaksi Selesai / Diambil';
        $data['transaksi'] = $this->Transaksi_model->getTransaksiSelesai();

        $this->load->view('templates/header', $data);
        $this->load->view('transaksi/selesai_diambil', $data);
        $this->load->view('templates/footer');
    }

    public function bayar($id)
    {
        $metode = $this->input->post('metode_bayar', true);
        $nominal_tunai   = $this->input->post('nominal_tunai_split', true);
        $nominal_digital = $this->input->post('nominal_digital_split', true);

        $updateData = [
            'status_bayar' => 'Lunas',
            'metode_bayar' => $metode
        ];

        if ($metode === 'Ganda') {
            $updateData['bayar']         = (int)$nominal_tunai + (int)$nominal_digital;
            $updateData['bayar_tunai']   = (int)$nominal_tunai;
            $updateData['bayar_digital'] = (int)$nominal_digital;
            $updateData['keterangan']    = "Split Payment: Tunai (Rp " . number_format($nominal_tunai,0,',','.') . ") & Non-Tunai (Rp " . number_format($nominal_digital,0,',','.') . ")";
        } else if ($metode === 'Tunai') {
            $bayar_tunggal = $this->input->post('bayar', true); 
            $updateData['bayar']         = $bayar_tunggal;
            $updateData['bayar_tunai']   = $bayar_tunggal;
            $updateData['bayar_digital'] = 0;
            $updateData['keterangan']    = "Pembayaran Tunai murni";
        } else {
            $total_harga_invoice = $this->db->get_where('transaksi', ['id' => $id])->row_array()['total_harga'];
            $updateData['bayar']         = $total_harga_invoice;
            $updateData['bayar_tunai']   = 0;
            $updateData['bayar_digital'] = $total_harga_invoice;
            $updateData['keterangan']    = "Pembayaran Non-Tunai murni (" . $metode . ")";
        }

        $this->db->where('id', $id);
        $this->db->update('transaksi', $updateData);

        $this->session->set_flashdata('flash', 'dibayar');
        $this->load->helper('aktivitas');
catat_log("Melunasi pembayaran nota #TRX-" . $id . " dengan metode: " . $metode);
        redirect('transaksi');
    }

    public function cetak($id)
    {
        $this->load->model('Transaksi_model');
        $data['tr'] = $this->Transaksi_model->getTransaksiById($id);

        if (!$data['tr']) {
            show_404(); 
        }

        $this->load->view('struk/cetak', $data); 
    }

    public function index()
    {
        if(empty($this->session->userdata('email'))){   
            redirect('login');
        }

        $data['judul'] = 'Transaksi Laundry';
        $data['transaksi'] = $this->Transaksi_model->getAllTransaksi();
        $data['pelanggan'] = $this->Pelanggan_model->getAllPelanggan();
        $data['daftar_layanan'] = $this->db->get('layanan')->result_array(); 
        $data['pembayaran'] = $this->db->get_where('pengaturan_pembayaran', ['id' => 1])->row_array();
        $data['rekening'] = $this->db->get('tbl_bank')->result_array();

        $this->form_validation->set_rules('id_pelanggan','Pelanggan','required');
        $this->form_validation->set_rules('berat','Berat','required');
        $this->form_validation->set_rules('harga_perkg','Harga','required');

        if ($this->form_validation->run() == FALSE){
            $this->load->view('templates/header', $data);
            $this->load->view('transaksi/index', $data); 
            $this->load->view('templates/footer');
        } else {
            $layanan_dipilih = $this->input->post('layanan', true);
            $jam_sekarang = (int)date('H');
            $is_ekspres = (strpos(strtolower($layanan_dipilih), 'ekspres') !== false || strpos(strtolower($layanan_dipilih), 'express') !== false);

            if ($is_ekspres && $jam_sekarang >= 16) {
                $this->session->set_flashdata('error_waktu', 'Gagal! Layanan Ekspres tidak menerima order di atas jam 16:00 WIB.');
                redirect('transaksi');
            } else {
                $this->Transaksi_model->tambahDataTransaksi();
                $this->session->set_flashdata('flash', 'ditambahkan');
                redirect('transaksi');
            }
        }
    }

    public function selesai($id)
    {
        $this->Transaksi_model->ubahStatus($id);
        $this->session->set_flashdata('flash', 'diselesaikan');
        $this->load->helper('aktivitas');
catat_log("Mengubah status pengerjaan cucian nota #TRX-" . $id . " menjadi Selesai");
        redirect('transaksi');
    }

    public function hapus($id)
    {
        $this->db->set('is_deleted', 1);
        $this->db->where('id', $id);
        $this->db->update('transaksi');

        $this->session->set_flashdata('flash', 'dihapus');
        $this->load->helper('aktivitas');
catat_log("Melakukan soft-delete pada data transaksi nota #TRX-" . $id);
        redirect('transaksi');
    }

   // FIX TOTAL: Kasus Selesai, Jalur Query Bersih & Akurat
  // FIX TOTAL: Hak Akses Superadmin Aktif & Aman dari Serangan URL Kasir
public function laporan()
    {
        // BARIKADE PROTEKSI: Hanya Superadmin yang boleh masuk
        $role = $this->session->userdata('role');
        if ($role !== 'Superadmin' && $role !== 'admin') {
            $this->session->set_flashdata('error_waktu', '⚠️ Akses Ditolak! Halaman ini hanya boleh diakses oleh Owner atau Admin.');
            redirect('transaksi');
        }

        // 1. Tangkap input tanggal secara aman
        $tanggal = $this->input->post('tanggal');
        if (!$tanggal) { $tanggal = $this->input->get('tanggal'); }
        if (!$tanggal) { $tanggal = date('Y-m-d'); }

        // 2. Ambil data transaksi harian terikat tabel pelanggan
        $this->db->select('transaksi.*, pelanggan.nama, pelanggan.nohp');
        $this->db->from('transaksi');
        $this->db->join('pelanggan', 'pelanggan.id = transaksi.id_pelanggan', 'left');
        $this->db->where("DATE(transaksi.tanggal_masuk) = '" . $this->db->escape_str($tanggal) . "'", NULL, FALSE); 
        $this->db->where('transaksi.is_deleted', 0); 
        $data['laporan'] = $this->db->get()->result_array();

        // 3. Hitung Total pemasukan harian
        $this->db->select_sum('total_harga');
        $this->db->where("DATE(tanggal_masuk) = '" . $this->db->escape_str($tanggal) . "'", NULL, FALSE); 
        $this->db->where('is_deleted', 0); 
        $data['total'] = $this->db->get('transaksi')->row_array();

        // 🚨 4. ANALISIS DATA GRAFIK OMSET 7 HARI TERAKHIR (FITUR SULTAN)
        // Mengambil data omset dari 6 hari lalu s/d hari ini
        $this->db->select("DATE(tanggal_masuk) as tgl, SUM(total_harga) as total");
        $this->db->from('transaksi');
        $this->db->where('tanggal_masuk >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)');
        $this->db->where('is_deleted', 0);
        $this->db->group_by('DATE(tanggal_masuk)');
        $this->db->order_by('DATE(tanggal_masuk)', 'ASC');
        $grafik_raw = $this->db->get()->result_array();

        // Mapping tanggal kosong agar tetap muncul Rp 0 di grafik (Akurasi Data Tinggi)
        $grafik_labels = [];
        $grafik_values = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $label = date('d M', strtotime($d));
            $total_tgl = 0;
            
            foreach ($grafik_raw as $g) {
                if ($g['tgl'] == $d) {
                    $total_tgl = (int)$g['total'];
                    break;
                }
            }
            $grafik_labels[] = $label;
            $grafik_values[] = $total_tgl;
        }
        $data['chart_labels'] = json_encode($grafik_labels);
        $data['chart_values'] = json_encode($grafik_values);

        $data['tanggal'] = $tanggal;

        $this->load->view('templates/header');
        $this->load->view('laporan/index', $data); // Mengarah ke views/laporan/index.php
        $this->load->view('templates/footer');
    }
    // FIX TERINTEGRASI: Rekap PDF Periode Terbaca Akurat & Anti-404
   // FIX TERINTEGRASI: Rekap PDF Periode Terbaca Akurat & Terkunci Hak Akses Superadmin
    public function cetak_periode()
    {
        // 🚨 1. BARIKADE PROTEKSI: Jika session role BUKAN Superadmin, langsung tendang keluar!
        if ($this->session->userdata('role') !== 'Superadmin') {
            $this->session->set_flashdata('error_waktu', '⚠️ Akses Ditolak! Anda tidak memiliki otoritas untuk mencetak rekapitulasi keuangan.');
            redirect('transaksi');
        }

        // 2. Ambil data rentang tanggal dari form get
        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_sampai = $this->input->get('tgl_sampai');

        // Jika user iseng akses langsung tanpa input tanggal, kembalikan ke laporan
        if (empty($tgl_mulai) || empty($tgl_sampai)) {
            redirect('transaksi/laporan');
        }

        // 3. Ambil semua data transaksi di rentang tanggal tersebut (Hanya data aktif/is_deleted = 0)
        $this->db->select('transaksi.*, pelanggan.nama');
        $this->db->from('transaksi');
        $this->db->join('pelanggan', 'pelanggan.id = transaksi.id_pelanggan', 'left');
        $this->db->where('transaksi.tanggal_masuk >=', $tgl_mulai);
        $this->db->where('transaksi.tanggal_masuk <=', $tgl_sampai);
        $this->db->where('transaksi.is_deleted', 0);
        $this->db->order_by('transaksi.id', 'ASC');
        $data['laporan'] = $this->db->get()->result_array();

        // 4. Hitung total nominal pendapatan untuk variabel $total_pendapatan di view
        $total = 0;
        foreach ($data['laporan'] as $l) {
            $total += $l['total_harga'];
        }
        $data['total_pendapatan'] = $total;

        // Oper parameter tanggal ke view template cetak
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_sampai'] = $tgl_sampai;

        // 🚨 KUNCI: Arahkan load view ke folder transaksi tempat kamu menyimpan template cetak kemarin
        $this->load->view('transaksi/cetak_laporan_periode', $data);
    }
    
    // FITUR SULTAN: Pengaturan Profil Toko Dinamis (Anti-Hardcode)
    public function profil_toko()
    {
        if ($this->session->userdata('role') !== 'Superadmin') {
            redirect('transaksi');
        }

        $data['judul'] = 'Pengaturan Profil Toko';
        $data['profil'] = $this->db->get_where('tbl_profil_toko', ['id' => 1])->row_array();

        $this->form_validation->set_rules('nama_laundry', 'Nama Laundry', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('no_whatsapp', 'No Whatsapp', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header', $data);
            $this->load->view('laporan/profil_toko', $data); // Kita buat filenya di langkah berikutnya
            $this->load->view('templates/footer');
        } else {
            $updateData = [
                'nama_laundry' => $this->input->post('nama_laundry', true),
                'alamat'       => $this->input->post('alamat', true),
                'no_whatsapp'  => $this->input->post('no_whatsapp', true),
                'teks_struk'   => $this->input->post('teks_struk', true)
            ];

            $this->db->where('id', 1);
            $this->db->update('tbl_profil_toko', $updateData);

            // Rekam jejak aktivitas ke log audit
            $this->load->helper('aktivitas');
            catat_log("Memperbarui konfigurasi identitas & profil toko laundry");

            $this->session->set_flashdata('flash', 'Profil Toko Berhasil Diperbarui!');
            redirect('transaksi/profil_toko');
        }
    }
    
    // FITUR SULTAN: Halaman Monitoring Log Aktivitas (Audit Trail)
    public function log_aktivitas()
    {
        // Hanya Superadmin yang boleh mengintip log aktivitas
        if ($this->session->userdata('role') !== 'Superadmin') {
            redirect('transaksi');
        }

        $data['judul'] = 'Log Aktivitas Sistem';
        
        // Ambil data log, urutkan dari yang paling baru
        $this->db->order_by('tanggal_akses', 'DESC');
        $data['log'] = $this->db->get('tbl_log_aktivitas')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('laporan/log_aktivitas', $data);
        $this->load->view('templates/footer');
    }
}