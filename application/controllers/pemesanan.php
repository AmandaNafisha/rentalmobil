<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pemesanan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_login')) {
            redirect('auth');
        }

        $this->load->model('pemesanan_model');
    }

    // ==========================
    // list pemesanan
    // ==========================
   public function index()
    {
        $data['pemesanan'] = $this->pemesanan_model->get_all();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pemesanan/index', $data);
        $this->load->view('templates/footer');
    }

    // ==========================
    // form tambah pemesanan
    // ==========================
    public function tambah()
    {
        $data['mobil'] = $this->db->get('mobil')->result();
        $data['supir'] = $this->db->get('supir')->result();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pemesanan/tambah', $data);
        $this->load->view('templates/footer');
    }

    // ==========================
    // simpan pemesanan
    // ==========================
    public function simpan()
    {
        $data = [

            'nama_customer' => $this->input->post('nama_customer'),

            'id_pelanggan' => $this->input->post('id_pelanggan'),

            'id_mobil' => $this->input->post('id_mobil'),

            'id_supir' => $this->input->post('id_supir') ?: NULL,

            'tanggal_sewa' => $this->input->post('tanggal_sewa'),

            'tanggal_kembali' => $this->input->post('tanggal_kembali'),

            'total_harga' => 500000,

            'status' => 'Diproses',

            'luar_kota' => $this->input->post('luar_kota'),

            'metode_pembayaran' => $this->input->post('metode_pembayaran')

        ];

        $this->db->insert('pemesanan', $data);

        redirect('customer/riwayat');
    }

    // ==========================
    // cetak laporan
    // ==========================
    public function cetak()
    {
        $bulan = $this->input->get('bulan');

        $this->db->select('pemesanan.*, mobil.merk, mobil.tipe');
        $this->db->from('pemesanan');
        $this->db->join(
            'mobil',
            'mobil.id_mobil = pemesanan.id_mobil'
        );

        if ($bulan) {
            $this->db->where(
                'DATE_FORMAT(tanggal_sewa,"%Y-%m") =',
                $bulan
            );
        }

        $data['data'] = $this->db->get()->result();
        $data['bulan'] = $bulan;

        $this->load->view(
            'laporan/cetak_pemesanan',
            $data
        );
    }
}