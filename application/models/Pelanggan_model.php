<?php

class Pelanggan_model extends CI_Model {

    public function getAllPelanggan()
    {
        return $this->db->get('pelanggan')->result_array();
    }

    public function cariDataPelanggan()
    {
        $keyword = $this->input->post('keyword', true);

        $this->db->like('nama', $keyword);
        $this->db->or_like('nohp', $keyword);
        $this->db->or_like('alamat', $keyword);

        return $this->db->get('pelanggan')->result_array();
    }

    public function tambahDataPelanggan()
{
    $data = [
        "nama" => $this->input->post('nama', true),
        "nohp" => $this->input->post('nohp', true),
        "alamat" => $this->input->post('alamat', true),
    ];

    $this->db->insert('pelanggan', $data);
}


    public function ubahDataPelanggan()
    {
        $data = [
            "nama" => $this->input->post('nama', true),
            "nohp" => $this->input->post('nohp', true),
            "alamat" => $this->input->post('alamat', true),

        ];

        $this->db->where('id', $this->input->post('id'));
        $this->db->update('pelanggan', $data);
    }

    public function hapusDataPelanggan($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('pelanggan');
    }
}
