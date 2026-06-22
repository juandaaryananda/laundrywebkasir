<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Memastikan session library ter-load dengan aman
        $this->load->library('session');
    }

    public function index()
    {
        // Jika user ternyata sudah login, langsung alihkan ke dashboard biar tidak login berkali-kali
        if ($this->session->userdata('status') === 'login') {
            redirect('dashboard');
        }

        $data['judul'] = 'Halaman Login';
        $this->load->view('admin/templates/admin_header', $data);
        $this->load->view('admin/login', $data);
        $this->load->view('admin/templates/admin_footer');
    }

    public function proses_login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        // Ambil data user berdasarkan email
        $user = $this->db->get_where('tbl_user', ['email' => $email])->row_array();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                
                // Mendaftarkan data user ke dalam Session CodeIgniter
                $data_session = [
                    'id'     => $user['id_user'],
                    'nama'   => $user['nama_lengkap'],
                    'email'  => $user['email'],
                    'role'   => $user['role'], // Sesi role aktif membaca dari database
                    'status' => "login"
                ];
                $this->session->set_userdata($data_session);

                redirect('dashboard'); 

            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Password salah!</div>');
                redirect('login'); // Diarahkan ke fungsi index controller ini
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Email tidak ditemukan!</div>');
            redirect('login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        // Redirect dibersihkan langsung mengarah ke rute login utama
        redirect('login');
    }
}