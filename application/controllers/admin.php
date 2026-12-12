
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form']);

        $this->load->model('Pemesanan_model', 'pemesanan_model');

        if (!$this->session->userdata('is_login')) {
            redirect('auth');
            return;
        }

        if ($this->session->userdata('role') !== 'admin') {
            redirect('auth');
            return;
        }
    }

    // ==========================================
    // DASHBOARD
    // ==========================================

    public function index()
    {
        redirect('admin/dashboard');
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard Admin';

        // DATA MOBIL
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

        // DATA SUPIR
        $data['total_driver'] = $this->db->count_all('supir');

        $data['driver_aktif'] = $this->db
            ->where('status', 'Aktif')
            ->count_all_results('supir');

        $data['driver_cuti'] = $this->db
            ->where('status', 'Cuti')
            ->count_all_results('supir');

        $data['driver_bertugas'] = $this->db
            ->where('status', 'Bertugas')
            ->count_all_results('supir');

        // DATA CUSTOMER
        $data['total_customer'] = $this->db
            ->count_all('pelanggan');

        // DATA PEMESANAN
        $data['total_rental'] =
            $this->pemesanan_model->count_all();

        $data['pemesanan_diproses'] =
            $this->pemesanan_model->count_by_status('Diproses');

        $data['pemesanan_disetujui'] =
            $this->pemesanan_model->count_by_status('Disetujui');

        $data['pemesanan_ditolak'] =
            $this->pemesanan_model->count_by_status('Ditolak');

        // TOTAL NILAI PEMESANAN DISETUJUI
        $total = $this->db
            ->select_sum('total_harga')
            ->where('status', 'Disetujui')
            ->get('pemesanan')
            ->row();

        $data['total_pendapatan'] =
            ($total && $total->total_harga !== NULL)
            ? (float) $total->total_harga
            : 0;

        // NILAI PEMESANAN BULAN INI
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
            ($bulanan && $bulanan->total_harga !== NULL)
            ? (float) $bulanan->total_harga
            : 0;

        // GRAFIK PEMESANAN DISETUJUI
        $hasil_grafik = $this->db
            ->select('MONTH(tanggal_sewa) AS bulan, SUM(total_harga) AS pendapatan')
            ->where('status', 'Disetujui')
            ->where('YEAR(tanggal_sewa)', date('Y'))
            ->group_by('MONTH(tanggal_sewa)')
            ->order_by('MONTH(tanggal_sewa)', 'ASC')
            ->get('pemesanan')
            ->result();

        $grafik = array_fill(1, 12, 0);

        foreach ($hasil_grafik as $row) {
            $grafik[(int) $row->bulan] =
                (float) $row->pendapatan;
        }

        $data['grafik_pendapatan'] = array_values($grafik);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DATA MOBIL
    // ==========================================

    public function kendaraan()
    {
        $data['title'] = 'Data Mobil';

        $data['mobil'] = $this->db
            ->order_by('id_mobil', 'DESC')
            ->get('mobil')
            ->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/mobil/index', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DATA SUPIR
    // ==========================================

    public function supir()
    {
        $data['title'] = 'Data Supir';

        $data['supir'] = $this->db
            ->order_by('id_supir', 'DESC')
            ->get('supir')
            ->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/supir/index', $data);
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
                pl.id_pelanggan,
                pl.id_user,
                pl.nama,
                pl.nik,
                pl.telepon,
                pl.alamat,
                u.username
            ')
            ->from('pelanggan pl')
            ->join(
                'users u',
                'u.id = pl.id_user',
                'left'
            )
            ->order_by('pl.id_pelanggan', 'DESC')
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

        // Mengambil data pemesanan beserta customer dan mobil
        $data['pemesanan'] = $this->db
            ->select('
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
            ')
            ->from('pemesanan p')
            ->join(
                'pelanggan pl',
                'pl.id_pelanggan = p.id_pelanggan',
                'left'
            )
            ->join(
                'mobil m',
                'm.id_mobil = p.id_mobil',
                'left'
            )
            ->order_by('p.id_pemesanan', 'DESC')
            ->get()
            ->result();

        // Nama customer menggunakan fallback
        foreach ($data['pemesanan'] as $p) {
            if (empty($p->nama_customer)) {
                $p->nama_customer = $p->nama_pelanggan ?? '';
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pemesanan/index', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // DETAIL PEMESANAN
    // ==========================================

    public function detail_pemesanan($id = NULL)
    {
        if (empty($id) || !ctype_digit((string) $id)) {
            show_404();
            return;
        }

        $data['pemesanan'] = $this->pemesanan_model->get_by_id($id);

        if (!$data['pemesanan']) {
            show_404();
            return;
        }

        $data['title'] = 'Detail Pemesanan';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pemesanan/detail', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // UPDATE STATUS PEMESANAN
    // ==========================================

    public function update_status($id = NULL)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/pemesanan');
            return;
        }

        if (empty($id) || !ctype_digit((string) $id)) {
            show_404();
            return;
        }

        $pemesanan = $this->pemesanan_model->get_by_id($id);

        if (!$pemesanan) {
            show_404();
            return;
        }

        $status = $this->input->post('status', TRUE);

        $status_valid = [
            'Diproses',
            'Disetujui',
            'Ditolak'
        ];

        if (!in_array($status, $status_valid, TRUE)) {
            $this->session->set_flashdata(
                'error',
                'Status pemesanan tidak valid.'
            );

            redirect('admin/pemesanan');
            return;
        }

        // Hanya mengubah status pemesanan
        // Tidak membuat pembayaran otomatis
        $hasil = $this->pemesanan_model->update_status($id, $status);

        if ($hasil) {
            $this->session->set_flashdata(
                'success',
                'Status pemesanan berhasil diubah menjadi ' . $status . '.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Status pemesanan gagal diperbarui.'
            );
        }

        redirect('admin/pemesanan');
    }

    // ==========================================
    // DATA PEMBAYARAN
    // ==========================================

    public function pembayaran()
    {
        $data['title'] = 'Data Pembayaran';

        $data['pembayaran'] = $this->db
            ->select('
                pb.id_pembayaran,
                pb.id_pemesanan,
                pb.status_pembayaran,
                pb.tanggal_bayar,
                pb.bukti_pembayaran,
                p.nama_customer,
                pl.nama AS nama_pelanggan,
                p.id_mobil,
                p.total_harga,
                p.status AS status_pemesanan,
                m.merk,
                m.tipe
            ')
            ->from('pembayaran pb')
            ->join(
                'pemesanan p',
                'p.id_pemesanan = pb.id_pemesanan',
                'left'
            )
            ->join(
                'pelanggan pl',
                'pl.id_pelanggan = p.id_pelanggan',
                'left'
            )
            ->join(
                'mobil m',
                'm.id_mobil = p.id_mobil',
                'left'
            )
            ->order_by('pb.id_pembayaran', 'DESC')
            ->get()
            ->result();

        foreach ($data['pembayaran'] as $pb) {
            if (empty($pb->nama_customer)) {
                $pb->nama_customer = $pb->nama_pelanggan ?? '';
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pembayaran', $data);
        $this->load->view('templates/footer');
    }

    // ==========================================
    // VERIFIKASI PEMBAYARAN
    // ==========================================

    public function verifikasi_pembayaran($id = NULL)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('admin/pembayaran');
            return;
        }

        if (empty($id) || !ctype_digit((string) $id)) {
            show_404();
            return;
        }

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

        if (
            strtolower(trim($pembayaran->status_pembayaran)) === 'verified'
        ) {
            $this->session->set_flashdata(
                'error',
                'Pembayaran sudah diverifikasi.'
            );

            redirect('admin/pembayaran');
            return;
        }

        if (empty($pembayaran->bukti_pembayaran)) {
            $this->session->set_flashdata(
                'error',
                'Bukti pembayaran belum diunggah customer.'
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
    // AMBIL DATA LAPORAN
    // ==========================================

    private function _ambil_laporan(
        $tanggal_dari = NULL,
        $tanggal_sampai = NULL,
        $status = NULL,
        $luar_kota = NULL
    ) {
        $this->db->select('
            p.id_pemesanan,
            p.id_pelanggan,
            p.nama_customer,
            pl.nama AS nama_pelanggan,
            pl.telepon,
            pl.nik,
            m.merk,
            m.tipe,
            m.plat_nomor,
            p.tanggal_sewa,
            p.tanggal_kembali,
            DATEDIFF(
                p.tanggal_kembali,
                p.tanggal_sewa
            ) AS lama_sewa,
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

        $hasil = $this->db
            ->order_by('p.tanggal_sewa', 'DESC')
            ->get()
            ->result();

        foreach ($hasil as $p) {
            if (empty($p->nama_customer)) {
                $p->nama_customer = $p->nama_pelanggan ?? '';
            }
        }

        return $hasil;
    }

    // ==========================================
    // LAPORAN
    // ==========================================

    public function laporan()
    {
        $tanggal_dari = $this->input->get('tanggal_dari');
        $tanggal_sampai = $this->input->get('tanggal_sampai');
        $status = $this->input->get('status');
        $luar_kota = $this->input->get('luar_kota');

        $data['pemesanan'] = $this->_ambil_laporan(
            $tanggal_dari,
            $tanggal_sampai,
            $status,
            $luar_kota
        );

        $data['total_pendapatan'] = 0;

        foreach ($data['pemesanan'] as $p) {
            if ($p->status === 'Disetujui') {
                $data['total_pendapatan'] += (float) $p->total_harga;
            }
        }

        $data['title'] = 'Laporan';
        $data['total_transaksi'] = count($data['pemesanan']);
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
    // KWITANSI
    // ==========================================

    public function kwitansi($id = NULL)
    {
        if (empty($id) || !ctype_digit((string) $id)) {
            show_404();
            return;
        }

        $data['p'] = $this->pemesanan_model->get_by_id($id);

        if (!$data['p']) {
            show_404();
            return;
        }

        if (empty($data['p']->nama_customer)) {
            $data['p']->nama_customer =
                $data['p']->nama_pelanggan ?? '';
        }

        $this->load->view('admin/laporan/cetak', $data);
    }

    // ==========================================
    // CETAK LAPORAN
    // ==========================================

    public function laporan_cetak()
    {
        $tanggal_dari = $this->input->get('tanggal_dari');
        $tanggal_sampai = $this->input->get('tanggal_sampai');
        $status = $this->input->get('status');
        $luar_kota = $this->input->get('luar_kota');

        $data['pemesanan'] = $this->_ambil_laporan(
            $tanggal_dari,
            $tanggal_sampai,
            $status,
            $luar_kota
        );

        $data['total_pendapatan'] = 0;

        foreach ($data['pemesanan'] as $p) {
            if ($p->status === 'Disetujui') {
                $data['total_pendapatan'] += (float) $p->total_harga;
            }
        }

        $data['total_transaksi'] = count($data['pemesanan']);
        $data['tanggal_dari'] = $tanggal_dari;
        $data['tanggal_sampai'] = $tanggal_sampai;
        $data['filter_status'] = $status;
        $data['filter_luar_kota'] = $luar_kota;

        $this->load->view('admin/laporan/cetak', $data);
    }
}
