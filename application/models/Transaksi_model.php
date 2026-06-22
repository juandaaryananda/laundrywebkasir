<?php

class Transaksi_model extends CI_Model {

   public function getAllTransaksi()
{
    $this->db->select('transaksi.*, pelanggan.nama');
    $this->db->from('transaksi');
    $this->db->join('pelanggan', 'pelanggan.id = transaksi.id_pelanggan');

    $this->db->where('is_deleted', 0); // ✅ GANTI INI

    return $this->db->get()->result_array();
}



public function getTransaksiSelesai()
{
    $this->db->select('transaksi.*, pelanggan.nama');
    $this->db->from('transaksi');
    $this->db->join('pelanggan', 'transaksi.id_pelanggan = pelanggan.id', 'left');
    $this->db->where('transaksi.status', 'Selesai');
    $this->db->where('is_deleted', 0);
    return $this->db->get()->result_array();
}




    public function getTransaksiById($id)
{
    $this->db->select('transaksi.*, pelanggan.nama');
    $this->db->from('transaksi');
    $this->db->join('pelanggan', 'pelanggan.id = transaksi.id_pelanggan', 'left');
    $this->db->where('transaksi.id', $id);
    return $this->db->get()->row_array(); // mengembalikan associative array
}


    public function getRiwayat()
    {
        $this->db->select('transaksi.*, pelanggan.nama');
        $this->db->from('transaksi');
        $this->db->join('pelanggan', 'pelanggan.id = transaksi.id_pelanggan');

        // ambil yg selesai & dihapus
        $this->db->where_in('status', ['Selesai', 'Dihapus']);
        $this->db->order_by('transaksi.id', 'DESC');

        return $this->db->get()->result_array();
    }

    public function tambahDataTransaksi()
    {
        $berat = $this->input->post('berat');
        $harga_perkg = $this->input->post('harga_perkg');
        $total = $berat * $harga_perkg;

        $data = [
            "id_pelanggan" => $this->input->post('id_pelanggan'),
            "layanan" => $this->input->post('layanan'),
            "berat" => $berat,
            "harga_perkg" => $harga_perkg,
            "total_harga" => $total,
            "status" => 'Proses',
            "tanggal_masuk" => date('Y-m-d')
        ];

        $this->db->insert('transaksi', $data);
    }

    public function ubahStatus($id)
    {
        $this->db->set('status', 'Selesai');
        $this->db->set('tanggal_selesai', date('Y-m-d'));
        $this->db->where('id', $id);
        $this->db->update('transaksi');
    }

    public function hapusDataTransaksi($id)
    {
        // ❗ bukan delete, tapi ubah status
        $this->db->set('status', 'Dihapus');
        $this->db->where('id', $id);
        $this->db->update('transaksi');
    }


}
