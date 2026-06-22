<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('catat_log')) {
    function catat_log($aktivitas) {
        // Mengambil instance core CodeIgniter global
        $CI =& get_instance();
        $CI->load->database();
        
        $data = [
            'id_user'   => $CI->session->userdata('id') ?? 0,
            'nama_user' => $CI->session->userdata('nama') ?? 'System',
            'role'      => $CI->session->userdata('role') ?? 'Guest',
            'aktivitas' => $aktivitas
        ];
        
        $CI->db->insert('tbl_log_aktivitas', $data);
    }
}