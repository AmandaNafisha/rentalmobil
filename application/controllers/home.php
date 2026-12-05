<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function index()
    {
        // Mengambil mobil yang tersedia dari database
        $data['mobil'] = $this->db
            ->select("
                id_mobil,
                merk,
                tipe,
                tahun,
                status,
                transmisi,
                kapasitas_kursi,
                bahan_bakar,
                harga_harian,
                harga_mingguan,
                harga_bulanan
            ")
            ->where('status', 'Tersedia')
            ->order_by('id_mobil', 'DESC')
            ->get('mobil')
            ->result_array();

        $this->load->view('home', $data);
    }
}