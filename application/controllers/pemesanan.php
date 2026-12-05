
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');
        $this->load->model('pemesanan_model');

        // Cek login
        if (!$this->session->userdata('is_login')) {
            redirect('auth');
        }

        // Khusus admin
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    // ==========================
    // DAFTAR PEMESANAN
    // ==========================
    public function index()
    {
        $data['title'] = 'Data Pemesanan';
        $data['pemesanan'] = $this->pemesanan_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('customer/pemesanan', $data);
        $this->load->view('templates/footer');
    }

    // ==========================
    // FORM TAMBAH PEMESANAN
    // ==========================
    public function tambah()
    {
        $data['title'] = 'Tambah Pemesanan';

        $data['mobil'] = $this->db
            ->where('status', 'Tersedia')
            ->get('mobil')
            ->result();

        $data['supir'] = $this->db
            ->where('status', 'Tersedia')
            ->get('supir')
            ->result();

        $data['pelanggan'] = $this->db
            ->get('pelanggan')
            ->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pemesanan/tambah', $data);
        $this->load->view('templates/footer');
    }

    // ==========================
    // SIMPAN PEMESANAN
    // ==========================
    public function simpan()
    {
        $id_pelanggan = $this->input->post('id_pelanggan', TRUE);
        $id_mobil = $this->input->post('id_mobil', TRUE);
        $id_supir = $this->input->post('id_supir', TRUE);

        $tanggal_sewa = $this->input->post('tanggal_sewa', TRUE);
        $tanggal_kembali = $this->input->post('tanggal_kembali', TRUE);

        $luar_kota = $this->input->post('luar_kota', TRUE);

        // Validasi input
        if (
            empty($id_pelanggan) ||
            empty($id_mobil) ||
            empty($tanggal_sewa) ||
            empty($tanggal_kembali) ||
            !in_array($luar_kota, ['Ya', 'Tidak'], TRUE)
        ) {
            $this->session->set_flashdata(
                'error',
                'Lengkapi semua data pemesanan.'
            );

            redirect('pemesanan/tambah');
            return;
        }

        // Validasi tanggal
        $mulai = DateTime::createFromFormat('!Y-m-d', $tanggal_sewa);
        $selesai = DateTime::createFromFormat('!Y-m-d', $tanggal_kembali);

        if (
            !$mulai ||
            !$selesai ||
            $mulai->format('Y-m-d') !== $tanggal_sewa ||
            $selesai->format('Y-m-d') !== $tanggal_kembali ||
            $selesai <= $mulai
        ) {
            $this->session->set_flashdata(
                'error',
                'Tanggal pemesanan tidak valid.'
            );

            redirect('pemesanan/tambah');
            return;
        }

        // Ambil data pelanggan
        $pelanggan = $this->db->get_where('pelanggan', [
            'id_pelanggan' => $id_pelanggan
        ])->row();

        if (!$pelanggan) {
            $this->session->set_flashdata(
                'error',
                'Data pelanggan tidak ditemukan.'
            );

            redirect('pemesanan/tambah');
            return;
        }

        // Ambil mobil tersedia
        $mobil = $this->db->get_where('mobil', [
            'id_mobil' => $id_mobil,
            'status' => 'Tersedia'
        ])->row();

        if (!$mobil) {
            $this->session->set_flashdata(
                'error',
                'Mobil tidak tersedia.'
            );

            redirect('pemesanan/tambah');
            return;
        }

        // Validasi supir jika dipilih
        if (!empty($id_supir)) {
            $supir = $this->db->get_where('supir', [
                'id_supir' => $id_supir,
                'status' => 'Tersedia'
            ])->row();

            if (!$supir) {
                $this->session->set_flashdata(
                    'error',
                    'Supir tidak tersedia.'
                );

                redirect('pemesanan/tambah');
                return;
            }
        } else {
            $id_supir = NULL;
        }

        // Hitung total harga
        $lama_sewa = $mulai->diff($selesai)->days;

        $harga_normal = (float) $mobil->harga_harian * $lama_sewa;

        $biaya_luar_kota = ($luar_kota == 'Ya')
            ? $harga_normal * 0.20
            : 0;

        $total_harga = $harga_normal + $biaya_luar_kota;

        // Data pemesanan
        $data_pemesanan = [
            'id_pelanggan'    => $id_pelanggan,
            'nama_customer'   => $pelanggan->nama,
            'id_mobil'        => $id_mobil,
            'id_supir'        => $id_supir,
            'tanggal_sewa'    => $tanggal_sewa,
            'tanggal_kembali' => $tanggal_kembali,
            'total_harga'     => $total_harga,
            'status'          => 'Diproses',
            'luar_kota'       => $luar_kota
        ];

        // Matikan debug agar transaksi bisa ditangani
        $debug_lama = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        // Mulai transaksi
        $this->db->trans_begin();

        // Simpan pemesanan
        $hasil = $this->db->insert(
            'pemesanan',
            $data_pemesanan
        );

        if (!$hasil) {
            $error = $this->db->error();

            $this->db->trans_rollback();
            $this->db->db_debug = $debug_lama;

            $this->session->set_flashdata(
                'error',
                'Gagal menyimpan pemesanan: ' . $error['message']
            );

            redirect('pemesanan/tambah');
            return;
        }

        // Ambil ID pemesanan
        $id_pemesanan = $this->db->insert_id();

        // Buat data pembayaran otomatis
        $data_pembayaran = [
            'id_pemesanan'      => $id_pemesanan,
            'status_pembayaran' => 'pending',
            'tanggal_bayar'     => NULL,
            'bukti_pembayaran'  => NULL
        ];

        $hasil = $this->db->insert(
            'pembayaran',
            $data_pembayaran
        );

        if (!$hasil || $this->db->trans_status() === FALSE) {
            $error = $this->db->error();

            $this->db->trans_rollback();
            $this->db->db_debug = $debug_lama;

            $this->session->set_flashdata(
                'error',
                'Gagal membuat data pembayaran: ' . $error['message']
            );

            redirect('pemesanan/tambah');
            return;
        }

        // Selesaikan transaksi
        $this->db->trans_commit();
        $this->db->db_debug = $debug_lama;

        $this->session->set_flashdata(
            'success',
            'Pemesanan berhasil ditambahkan.'
        );

        redirect('pemesanan');
    }

    // ==========================
    // CETAK LAPORAN PEMESANAN
    // ==========================
    public function cetak()
    {
        $bulan = $this->input->get('bulan', TRUE);

        $this->db->select('
            pemesanan.*,
            mobil.merk,
            mobil.tipe
        ');

        $this->db->from('pemesanan');

        $this->db->join(
            'mobil',
            'mobil.id_mobil = pemesanan.id_mobil'
        );

        if (!empty($bulan)) {
            $this->db->where(
                'DATE_FORMAT(pemesanan.tanggal_sewa, "%Y-%m") =',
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
