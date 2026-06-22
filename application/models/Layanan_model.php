<?php

class Layanan_model extends CI_Model {

    public function getAllLayanan()
    {
        return $this->db->get('layanan')->result_array();
    }

    public function tambahDataLayanan()
    {
        $data = [
            "nama_layanan" => $this->input->post('nama_layanan', true),
            "harga" => $this->input->post('harga', true)
        ];

        $this->db->insert('layanan', $data);
    }

    public function ubahDataLayanan($id)
    {
        $data = [
            "nama_layanan" => $this->input->post('nama_layanan', true),
            "harga" => $this->input->post('harga', true)
        ];

        $this->db->where('id', $id);
        $this->db->update('layanan', $data);
    }

    public function hapusDataLayanan($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('layanan');
    }
}