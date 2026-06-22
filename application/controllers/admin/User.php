<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // KUNCI 1: Jika belum login (session kosong), tendang ke halaman login
        if (empty($this->session->userdata('role'))) {
            redirect('admin/login');
        }
        
        // KUNCI 2: Jika yang login BUKAN admin DAN BUKAN Superadmin, oper ke dashboard
$role = $this->session->userdata('role');
if ($role !== 'admin' && $role !== 'Superadmin') {
    redirect('dashboard');
}
    }

    public function index()
    {
        $data['judul'] = 'Kelola Akun Kasir';
        $data['kasir'] = $this->db->get_where('tbl_user', ['role' => 'kasir'])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('admin/user/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $nama     = $this->input->post('nama_lengkap');
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $cek_email = $this->db->get_where('tbl_user', ['email' => $email])->num_rows();
        if($cek_email > 0) {
            $this->session->set_flashdata('error_user', 'Email sudah terdaftar! Gunakan email lain.');
            redirect('admin/user');
        }

        $data = [
            'nama_lengkap' => $nama,
            'email'        => $email,
            'password'     => password_hash($password, PASSWORD_DEFAULT),
            'role'         => 'kasir'
        ];

        $this->db->insert('tbl_user', $data);
        $this->session->set_flashdata('sukses_user', 'Akun Kasir baru berhasil didaftarkan!');
        redirect('admin/user');
    }

    public function edit($id)
    {
        $nama     = $this->input->post('nama_lengkap');
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        $user_lama = $this->db->get_where('tbl_user', ['id_user' => $id])->row_array();
        if ($user_lama['email'] !== $email) {
            $cek_email = $this->db->get_where('tbl_user', ['email' => $email])->num_rows();
            if($cek_email > 0) {
                $this->session->set_flashdata('error_user', 'Email sudah digunakan oleh akun lain! Gagal memperbarui.');
                redirect('admin/user');
            }
        }

        $data = [
            'nama_lengkap' => $nama,
            'email'        => $email
        ];

        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->db->update('tbl_user', $data, ['id_user' => $id]);
        $this->session->set_flashdata('sukses_user', 'Data Akun Kasir berhasil diperbarui!');
        redirect('admin/user');
    }

    public function hapus($id)
    {
        $this->db->delete('tbl_user', ['id_user' => $id]);
        $this->session->set_flashdata('sukses_user', 'Akun Kasir berhasil dihapus!');
        redirect('admin/user');
    }
}