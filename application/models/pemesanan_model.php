
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Mengambil semua data pemesanan untuk admin
    public function get_all()
    {
        $this->db->select("
            p.id_pemesanan,
            p.id_pelanggan,
            p.nama_customer,
            p.id_mobil,
            p.id_supir,
            p.tanggal_sewa,
            p.tanggal_kembali,
            p.total_harga,
            p.status,
            p.luar_kota,
            pl.nama AS nama_pelanggan,
            pl.nik,
            pl.telepon,
            pl.alamat,
            m.merk,
            m.tipe,
            m.plat_nomor
        ");

        $this->db->from('pemesanan p');

        $this->db->join(
            'pelanggan pl',
            'pl.id_pelanggan = p.id_pelanggan',
            'left'
        );

        $this->db->join(
            'mobil m',
            'm.id_mobil = p.id_mobil',
            'left'
        );

        $this->db->order_by('p.id_pemesanan', 'DESC');

        return $this->db->get()->result();
    }

    // Mengambil satu pemesanan
    public function get_by_id($id)
    {
        $this->db->select("
            p.*,
            pl.nama AS nama_pelanggan,
            pl.nik,
            pl.telepon,
            pl.alamat,
            m.merk,
            m.tipe,
            m.plat_nomor
        ");

        $this->db->from('pemesanan p');
        $this->db->join(
            'pelanggan pl',
            'pl.id_pelanggan = p.id_pelanggan',
            'left'
        );
        $this->db->join(
            'mobil m',
            'm.id_mobil = p.id_mobil',
            'left'
        );

        $this->db->where('p.id_pemesanan', $id);

        return $this->db->get()->row();
    }

    // Mengubah status pemesanan
    public function update_status($id, $status)
    {
        $status_valid = ['Diproses', 'Disetujui', 'Ditolak'];

        if (!in_array($status, $status_valid, true)) {
            return false;
        }

        return $this->db
            ->where('id_pemesanan', $id)
            ->update('pemesanan', [
                'status' => $status
            ]);
    }

    // Menghitung semua pemesanan
    public function count_all()
    {
        return $this->db->count_all('pemesanan');
    }
}
