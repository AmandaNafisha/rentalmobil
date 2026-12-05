
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supir_model extends CI_Model
{
    private $table = 'supir';

    public function __construct()
    {
        parent::__construct();
    }

    // Mengambil semua data supir termasuk status
    public function get_all()
    {
        return $this->db
                    ->select('id_supir, nama, telepon, alamat, status')
                    ->from($this->table)
                    ->order_by('id_supir', 'DESC')
                    ->get()
                    ->result();
    }

    // Mengambil detail supir berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
                    ->select('id_supir, nama, telepon, alamat, status')
                    ->where('id_supir', $id)
                    ->get($this->table)
                    ->row();
    }

    // Menambahkan data supir
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Memperbarui data supir
    public function update($id, $data)
    {
        return $this->db
                    ->where('id_supir', $id)
                    ->update($this->table, $data);
    }

    // Menghapus data supir
    public function delete($id)
    {
        return $this->db
                    ->where('id_supir', $id)
                    ->delete($this->table);
    }

    // Menghitung seluruh supir
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    // Menghitung supir tersedia
    public function count_tersedia()
    {
        return $this->db
                    ->where('status', 'Tersedia')
                    ->count_all_results($this->table);
    }
}
