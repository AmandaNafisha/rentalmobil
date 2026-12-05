<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan_model extends CI_Model
{
    // ==========================
    // MENGAMBIL SEMUA PEMESANAN
    // ==========================
    public function get_all()
    {
        $this->db->select('
            p.id_pemesanan,
            p.id_pelanggan,
            p.id_mobil,
            p.id_supir,
            p.tanggal_sewa,
            p.tanggal_kembali,
            p.total_harga,
            p.status,
            p.luar_kota,
            COALESCE(NULLIF(TRIM(p.nama_customer), ""), pl.nama, "-") AS nama_customer,
            pl.nik,
            pl.telepon,
            pl.alamat,
            m.merk,
            m.tipe,
            m.plat_nomor,
            s.nama AS nama_supir
        ');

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

        $this->db->join(
            'supir s',
            's.id_supir = p.id_supir',
            'left'
        );

        $this->db->order_by('p.id_pemesanan', 'DESC');

        return $this->db->get()->result();
    }

    // ==========================
    // MENGAMBIL PEMESANAN BERDASARKAN ID
    // ==========================
    public function get_by_id($id)
    {
        $this->db->select('
            p.id_pemesanan,
            p.id_pelanggan,
            p.id_mobil,
            p.id_supir,
            p.tanggal_sewa,
            p.tanggal_kembali,
            p.total_harga,
            p.status,
            p.luar_kota,
            COALESCE(NULLIF(TRIM(p.nama_customer), ""), pl.nama, "-") AS nama_customer,
            pl.nik,
            pl.telepon,
            pl.alamat,
            m.merk,
            m.tipe,
            m.plat_nomor,
            s.nama AS nama_supir
        ');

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

        $this->db->join(
            'supir s',
            's.id_supir = p.id_supir',
            'left'
        );

        $this->db->where('p.id_pemesanan', $id);

        return $this->db->get()->row();
    }

    // ==========================
    // TAMBAH PEMESANAN
    // ==========================
    public function insert($data)
    {
        return $this->db->insert('pemesanan', $data);
    }

    // ==========================
    // UPDATE STATUS PEMESANAN
    // ==========================
    public function update_status($id, $status)
    {
        return $this->db
            ->where('id_pemesanan', $id)
            ->update('pemesanan', [
                'status' => $status
            ]);
    }

    // ==========================
    // HAPUS PEMESANAN
    // ==========================
    public function delete($id)
    {
        return $this->db
            ->where('id_pemesanan', $id)
            ->delete('pemesanan');
    }
}