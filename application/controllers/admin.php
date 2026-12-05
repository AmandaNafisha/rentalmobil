<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_login')) {
            redirect('auth');
        }

        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }

        $this->load->database();
        $this->load->model('pemesanan_model');
    }

    // ==========================================
    // DASHBOARD ADMIN
    // ==========================================

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard Admin';

        $data['mobil_tersedia'] = $this->db
            ->where('status', 'Tersedia')
            ->count_all_results('mobil');

        $data['mobil_disewa'] = $this->db
            ->where('status', 'Disewa')
            ->count_all_results('mobil');

        $data['mobil_servis'] = $this->db
            ->where('status', 'Servis')
            ->count_all_results('mobil');

        $data['total_mobil'] = $this->db->count_all('mobil');

        $data['driver_aktif'] = $this->db
            ->where('status', 'Aktif')
            ->count_all_results('supir');

        $data['driver_cuti'] = $this->db
            ->where('status', 'Cuti')
            ->count_all_results('supir');

        $data['driver_bertugas'] = $this->db
            ->where('status', 'Bertugas')
            ->count_all_results('supir');

        $data['total_driver'] = $this->db->count_all('supir');

        $data['total_rental'] = $this->db
            ->count_all('pemesanan');

        $total = $this->db
            ->select_sum('total_harga')
            ->where('status', 'Disetujui')
            ->get('pemesanan')
            ->row();

        $data['total_pendapatan'] =
            ($total && $total->total_harga !== null)
            ? (float) $total->total_harga
            : 0;

        $awal_bulan = date('Y-m-01');
        $awal_bulan_depan = date('Y-m-01', strtotime('+1 month'));

        $bulanan = $this->db
            ->select_sum('total_harga')
            ->where('status', 'Disetujui')
            ->where('tanggal_sewa >=', $awal_bulan)
            ->where('tanggal_sewa <', $awal_bulan_depan)
            ->get('pemesanan')
            ->row();

        $data['pendapatan_bulan_ini'] =
            ($bulanan && $bulanan->total_harga !== null)
            ? (float) $bulanan->total_harga
            : 0;

        $tahun = date('Y');

        $hasil_grafik = $this->db
            ->select('MONTH(tanggal_sewa) AS bulan, SUM(total_harga) AS pendapatan')
            ->where('status', 'Disetujui')
            ->where('YEAR(tanggal_sewa)', $tahun)
            ->group_by('MONTH(tanggal_sewa)')
            ->order_by('MONTH(tanggal_sewa)', 'ASC')
            ->get('pemesanan')
            ->result();

        $grafik_pendapatan = array_fill(1, 12, 0);

        foreach ($hasil_grafik as $row) {
            $grafik_pendapatan[(int) $row->bulan] =
                (float) $row->pendapatan;
        }

        $data['grafik_pendapatan'] =
            array_values($grafik_pendapatan);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DATA KENDARAAN
    // ==========================================

    public function kendaraan()
    {
        $data['title'] = 'Data Mobil';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/mobil/index');
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DATA SUPIR
    // ==========================================

    public function supir()
    {
        $data['title'] = 'Data Supir';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/supir/index');
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DATA CUSTOMER
    // ==========================================

    public function customer()
    {
        $data['title'] = 'Data Customer';

        $data['customer'] = $this->db
            ->select('
                pelanggan.id_pelanggan,
                pelanggan.id_user,
                pelanggan.nama,
                pelanggan.nik,
                pelanggan.telepon,
                pelanggan.alamat,
                users.username
            ')
            ->from('pelanggan')
            ->join(
                'users',
                'users.id = pelanggan.id_user',
                'left'
            )
            ->order_by('pelanggan.id_pelanggan', 'DESC')
            ->get()
            ->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/customer', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DATA PEMESANAN
    // ==========================================

    public function pemesanan()
    {
        $data['title'] = 'Data Pemesanan';

        $data['pemesanan'] = $this->pemesanan_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pemesanan/index', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DATA PEMBAYARAN
    // ==========================================

    public function pembayaran()
    {
        $data['title'] = 'Data Pembayaran';

        $data['pembayaran'] = $this->db
            ->select('
                pembayaran.id_pembayaran,
                pembayaran.id_pemesanan,
                pembayaran.status_pembayaran,
                pembayaran.tanggal_bayar,
                pembayaran.bukti_pembayaran,
                COALESCE(pemesanan.nama_customer, pelanggan.nama) AS nama_customer,
                pemesanan.id_mobil,
                pemesanan.total_harga,
                mobil.merk,
                mobil.tipe
            ')
            ->from('pembayaran')
            ->join(
                'pemesanan',
                'pemesanan.id_pemesanan = pembayaran.id_pemesanan',
                'left'
            )
            ->join(
                'pelanggan',
                'pelanggan.id_pelanggan = pemesanan.id_pelanggan',
                'left'
            )
            ->join(
                'mobil',
                'mobil.id_mobil = pemesanan.id_mobil',
                'left'
            )
            ->order_by('pembayaran.id_pembayaran', 'DESC')
            ->get()
            ->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pembayaran', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // VERIFIKASI PEMBAYARAN
    // ==========================================

    public function verifikasi_pembayaran($id)
    {
        $pembayaran = $this->db
            ->get_where('pembayaran', [
                'id_pembayaran' => $id
            ])
            ->row();

        if (!$pembayaran) {
            $this->session->set_flashdata(
                'error',
                'Data pembayaran tidak ditemukan.'
            );

            redirect('admin/pembayaran');
            return;
        }

        if (strtolower($pembayaran->status_pembayaran) == 'verified') {
            $this->session->set_flashdata(
                'error',
                'Pembayaran sudah diverifikasi.'
            );

            redirect('admin/pembayaran');
            return;
        }

        $hasil = $this->db
            ->where('id_pembayaran', $id)
            ->update('pembayaran', [
                'status_pembayaran' => 'verified'
            ]);

        if ($hasil) {
            $this->session->set_flashdata(
                'success',
                'Pembayaran berhasil diverifikasi.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Pembayaran gagal diverifikasi.'
            );
        }

        redirect('admin/pembayaran');
    }

    // ==========================================
    // LAPORAN
    // ==========================================

    public function laporan()
    {
        $tanggal_dari   = $this->input->get('tanggal_dari');
        $tanggal_sampai = $this->input->get('tanggal_sampai');
        $status         = $this->input->get('status');
        $luar_kota      = $this->input->get('luar_kota');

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
            p.luar_kota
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

        if (!empty($tanggal_dari)) {
            $this->db->where(
                'p.tanggal_sewa >=',
                $tanggal_dari
            );
        }

        if (!empty($tanggal_sampai)) {
            $this->db->where(
                'p.tanggal_sewa <=',
                $tanggal_sampai
            );
        }

        if (!empty($status)) {
            $this->db->where('p.status', $status);
        }

        if (!empty($luar_kota)) {
            $this->db->where('p.luar_kota', $luar_kota);
        }

        $this->db->order_by('p.tanggal_sewa', 'DESC');

        $pemesanan = $this->db->get()->result();

        $total_pendapatan = 0;

        foreach ($pemesanan as $p) {
            $total_pendapatan += (float) $p->total_harga;
        }

        $data['title'] = 'Laporan';
        $data['pemesanan'] = $pemesanan;
        $data['total_pendapatan'] = $total_pendapatan;
        $data['total_transaksi'] = count($pemesanan);
        $data['tanggal_dari'] = $tanggal_dari;
        $data['tanggal_sampai'] = $tanggal_sampai;
        $data['filter_status'] = $status;
        $data['filter_luar_kota'] = $luar_kota;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // CETAK KWITANSI
    // ==========================================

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
            p.luar_kota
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

        $data['p'] = $this->db->get()->row();

        if (!$data['p']) {
            show_404();
            return;
        }

        $this->load->view('admin/laporan/cetak', $data);
    }

    // ==========================================
    // CETAK LAPORAN
    // ==========================================

    public function laporan_cetak()
    {
        $tanggal_dari   = $this->input->get('tanggal_dari');
        $tanggal_sampai = $this->input->get('tanggal_sampai');
        $status         = $this->input->get('status');
        $luar_kota      = $this->input->get('luar_kota');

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
            p.luar_kota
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

        if (!empty($tanggal_dari)) {
            $this->db->where(
                'p.tanggal_sewa >=',
                $tanggal_dari
            );
        }

        if (!empty($tanggal_sampai)) {
            $this->db->where(
                'p.tanggal_sewa <=',
                $tanggal_sampai
            );
        }

        if (!empty($status)) {
            $this->db->where('p.status', $status);
        }

        if (!empty($luar_kota)) {
            $this->db->where('p.luar_kota', $luar_kota);
        }

        $this->db->order_by('p.tanggal_sewa', 'ASC');

        $pemesanan = $this->db->get()->result();

        $total_pendapatan = 0;

        foreach ($pemesanan as $p) {
            $total_pendapatan += (float) $p->total_harga;
        }

        $data['pemesanan'] = $pemesanan;
        $data['total_pendapatan'] = $total_pendapatan;
        $data['total_transaksi'] = count($pemesanan);
        $data['tanggal_dari'] = $tanggal_dari;
        $data['tanggal_sampai'] = $tanggal_sampai;
        $data['filter_status'] = $status;
        $data['filter_luar_kota'] = $luar_kota;

        $this->load->view('admin/laporan/cetak', $data);
    }
}