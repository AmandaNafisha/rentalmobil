
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_login')) {
            redirect('auth');
        }

        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->model('pemesanan_model');
    }

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $data['title'] = 'dashboard admin';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/dashboard');
        $this->load->view('templates/footer');
    }

    public function kendaraan()
    {
        $data['title'] = 'data mobil';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/mobil/index');
        $this->load->view('templates/footer');
    }

    public function supir()
    {
        $data['title'] = 'data supir';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/supir/index');
        $this->load->view('templates/footer');
    }

    public function pemesanan()
    {
        $data['title'] = 'data pemesanan';

        $data['pemesanan'] = $this->pemesanan_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pemesanan/index', $data);
        $this->load->view('templates/footer');
    }

    public function pembayaran()
    {
        $data['title'] = 'data pembayaran';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pembayaran/index');
        $this->load->view('templates/footer');
    }

    public function laporan()
    {
        $tanggal_dari      = $this->input->get('tanggal_dari');
        $tanggal_sampai    = $this->input->get('tanggal_sampai');
        $status            = $this->input->get('status');
        $luar_kota         = $this->input->get('luar_kota');
        $metode_pembayaran = $this->input->get('metode_pembayaran');

        $this->db->select('
            p.id_pemesanan,
            p.nama_customer,
            pl.nama AS nama_pelanggan,
            pl.telepon,
            pl.nik,
            m.merk,
            m.tipe,
            m.plat_nomor,
            s.nama AS nama_supir,
            p.tanggal_sewa,
            p.tanggal_kembali,
            DATEDIFF(p.tanggal_kembali, p.tanggal_sewa) AS lama_sewa,
            p.total_harga,
            p.status,
            p.luar_kota,
            p.metode_pembayaran
        ');

        $this->db->from('pemesanan p');
        $this->db->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left');
        $this->db->join('mobil m', 'm.id_mobil = p.id_mobil', 'left');
        $this->db->join('supir s', 's.id_supir = p.id_supir', 'left');

        if (!empty($tanggal_dari)) {
            $this->db->where('p.tanggal_sewa >=', $tanggal_dari);
        }

        if (!empty($tanggal_sampai)) {
            $this->db->where('p.tanggal_sewa <=', $tanggal_sampai);
        }

        if (!empty($status)) {
            $this->db->where('p.status', $status);
        }

        if (!empty($luar_kota)) {
            $this->db->where('p.luar_kota', $luar_kota);
        }

        if (!empty($metode_pembayaran)) {
            $this->db->where('p.metode_pembayaran', $metode_pembayaran);
        }

        $this->db->order_by('p.tanggal_sewa', 'DESC');

        $pemesanan = $this->db->get()->result();

        $total_pendapatan = 0;

        foreach ($pemesanan as $p) {
            $total_pendapatan += $p->total_harga;
        }

        $data['title'] = 'laporan';
        $data['pemesanan'] = $pemesanan;
        $data['total_pendapatan'] = $total_pendapatan;
        $data['total_transaksi'] = count($pemesanan);
        $data['tanggal_dari'] = $tanggal_dari;
        $data['tanggal_sampai'] = $tanggal_sampai;
        $data['filter_status'] = $status;
        $data['filter_luar_kota'] = $luar_kota;
        $data['filter_metode'] = $metode_pembayaran;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('templates/footer');
    }

    public function kwitansi($id)
    {
        $this->db->select('
            p.id_pemesanan,
            p.nama_customer,
            pl.telepon,
            pl.nik,
            m.merk,
            m.tipe,
            m.plat_nomor,
            s.nama AS nama_supir,
            p.tanggal_sewa,
            p.tanggal_kembali,
            DATEDIFF(p.tanggal_kembali, p.tanggal_sewa) AS lama_sewa,
            p.total_harga,
            p.status,
            p.luar_kota,
            p.metode_pembayaran
        ');

        $this->db->from('pemesanan p');
        $this->db->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left');
        $this->db->join('mobil m', 'm.id_mobil = p.id_mobil', 'left');
        $this->db->join('supir s', 's.id_supir = p.id_supir', 'left');
        $this->db->where('p.id_pemesanan', $id);

        $data['p'] = $this->db->get()->row();

        if (!$data['p']) {
            show_404();
        }

        $this->load->view('admin/laporan/cetak', $data);
    }

    public function laporan_cetak()
    {
        $tanggal_dari      = $this->input->get('tanggal_dari');
        $tanggal_sampai    = $this->input->get('tanggal_sampai');
        $status            = $this->input->get('status');
        $luar_kota         = $this->input->get('luar_kota');
        $metode_pembayaran = $this->input->get('metode_pembayaran');

        $this->db->select('
            p.id_pemesanan,
            p.nama_customer,
            pl.nama AS nama_pelanggan,
            pl.telepon,
            pl.nik,
            m.merk,
            m.tipe,
            m.plat_nomor,
            s.nama AS nama_supir,
            p.tanggal_sewa,
            p.tanggal_kembali,
            DATEDIFF(p.tanggal_kembali, p.tanggal_sewa) AS lama_sewa,
            p.total_harga,
            p.status,
            p.luar_kota,
            p.metode_pembayaran
        ');

        $this->db->from('pemesanan p');
        $this->db->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left');
        $this->db->join('mobil m', 'm.id_mobil = p.id_mobil', 'left');
        $this->db->join('supir s', 's.id_supir = p.id_supir', 'left');

        if (!empty($tanggal_dari)) {
            $this->db->where('p.tanggal_sewa >=', $tanggal_dari);
        }

        if (!empty($tanggal_sampai)) {
            $this->db->where('p.tanggal_sewa <=', $tanggal_sampai);
        }

        if (!empty($status)) {
            $this->db->where('p.status', $status);
        }

        if (!empty($luar_kota)) {
            $this->db->where('p.luar_kota', $luar_kota);
        }

        if (!empty($metode_pembayaran)) {
            $this->db->where('p.metode_pembayaran', $metode_pembayaran);
        }

        $this->db->order_by('p.tanggal_sewa', 'ASC');

        $pemesanan = $this->db->get()->result();

        $total_pendapatan = 0;

        foreach ($pemesanan as $p) {
            $total_pendapatan += $p->total_harga;
        }

        $data['pemesanan'] = $pemesanan;
        $data['total_pendapatan'] = $total_pendapatan;
        $data['total_transaksi'] = count($pemesanan);
        $data['tanggal_dari'] = $tanggal_dari;
        $data['tanggal_sampai'] = $tanggal_sampai;
        $data['filter_status'] = $status;
        $data['filter_luar_kota'] = $luar_kota;
        $data['filter_metode'] = $metode_pembayaran;

        // Halaman cetak tanpa header dan sidebar
        $this->load->view('admin/laporan/cetak', $data);
    }
}
