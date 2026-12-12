
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);

        if (!$this->session->userdata('is_login')) {
            redirect('auth');
            exit;
        }

        if ($this->session->userdata('role') !== 'customer') {
            redirect('auth');
            exit;
        }
    }

    // =====================================
    // DASHBOARD CUSTOMER
    // =====================================

    public function index()
    {
        redirect('customer/dashboard');
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard Customer';

        $this->load->view('templates/header', $data);
        $this->load->view('customer/dashboard', $data);
        $this->load->view('templates/footer');
    }

    // =====================================
    // DAFTAR MOBIL
    // =====================================

    public function mobil()
    {
        $data['title'] = 'Daftar Mobil';

        $data['mobil'] = $this->db
            ->where('status', 'Tersedia')
            ->order_by('id_mobil', 'DESC')
            ->get('mobil')
            ->result();

        $this->load->view('templates/header', $data);
        $this->load->view('customer/mobil', $data);
        $this->load->view('templates/footer');
    }

    // =====================================
    // FORM PEMESANAN
    // =====================================

    public function pemesanan()
    {
        $id_user = $this->session->userdata('id');

        $data['title'] = 'Pemesanan Mobil';

        $data['pelanggan'] = $this->db
            ->get_where('pelanggan', [
                'id_user' => $id_user
            ])
            ->row();

        $data['mobil'] = $this->db
            ->where('status', 'Tersedia')
            ->order_by('id_mobil', 'DESC')
            ->get('mobil')
            ->result();

        $data['supir'] = $this->db
            ->where('status', 'Tersedia')
            ->order_by('id_supir', 'DESC')
            ->get('supir')
            ->result();

        $this->load->view('customer/pemesanan', $data);
    }

    // =====================================
    // PROSES PEMESANAN
    // =====================================

    public function proses_pemesanan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('customer/pemesanan');
            return;
        }

        $id_user = $this->session->userdata('id');

        if (empty($id_user)) {
            redirect('auth');
            return;
        }

        // Ambil data form
        $nama = trim($this->input->post('nama_customer', TRUE));
        $nik = trim($this->input->post('nik', TRUE));
        $telepon = trim($this->input->post('telepon', TRUE));
        $alamat = trim($this->input->post('alamat', TRUE));

        $id_mobil = (int) $this->input->post('id_mobil');
        $id_supir = $this->input->post('id_supir');

        $tanggal_sewa = $this->input->post('tanggal_sewa', TRUE);
        $tanggal_kembali = $this->input->post('tanggal_kembali', TRUE);
        $luar_kota = $this->input->post('luar_kota', TRUE);
        $pakai_supir = $this->input->post('pakai_supir', TRUE);

        // Validasi data wajib
        if (
            empty($nama) ||
            empty($nik) ||
            empty($telepon) ||
            empty($alamat) ||
            empty($id_mobil) ||
            empty($tanggal_sewa) ||
            empty($tanggal_kembali)
        ) {
            $this->session->set_flashdata(
                'error',
                'Semua data pemesanan wajib diisi.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // Validasi NIK
        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            $this->session->set_flashdata(
                'error',
                'NIK harus terdiri dari 16 angka.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // Validasi tanggal
        $format_tanggal = '/^\d{4}-\d{2}-\d{2}$/';

        if (
            !preg_match($format_tanggal, $tanggal_sewa) ||
            !preg_match($format_tanggal, $tanggal_kembali)
        ) {
            $this->session->set_flashdata(
                'error',
                'Format tanggal tidak valid.'
            );

            redirect('customer/pemesanan');
            return;
        }

        try {
            $mulai = new DateTime($tanggal_sewa);
            $selesai = new DateTime($tanggal_kembali);
            $hari_ini = new DateTime(date('Y-m-d'));
        } catch (Exception $e) {
            $this->session->set_flashdata(
                'error',
                'Tanggal pemesanan tidak valid.'
            );

            redirect('customer/pemesanan');
            return;
        }

        if (
            $mulai->format('Y-m-d') !== $tanggal_sewa ||
            $selesai->format('Y-m-d') !== $tanggal_kembali ||
            $mulai < $hari_ini ||
            $selesai <= $mulai
        ) {
            $this->session->set_flashdata(
                'error',
                'Tanggal sewa atau tanggal kembali tidak valid.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // Validasi pilihan luar kota
        if (!in_array($luar_kota, ['Ya', 'Tidak'], TRUE)) {
            $luar_kota = 'Tidak';
        }

        // Validasi pilihan supir
        if (!in_array($pakai_supir, ['Ya', 'Tidak'], TRUE)) {
            $pakai_supir = empty($id_supir) ? 'Tidak' : 'Ya';
        }

        if ($pakai_supir === 'Tidak') {
            $id_supir = NULL;
        } else {
            $id_supir = (int) $id_supir;

            if (empty($id_supir)) {
                $this->session->set_flashdata(
                    'error',
                    'Silakan pilih supir.'
                );

                redirect('customer/pemesanan');
                return;
            }
        }

        // Cek mobil tersedia
        $mobil = $this->db
            ->where('id_mobil', $id_mobil)
            ->where('status', 'Tersedia')
            ->get('mobil')
            ->row();

        if (!$mobil) {
            $this->session->set_flashdata(
                'error',
                'Mobil tidak tersedia. Silakan pilih mobil lain.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // Cek supir jika digunakan
        if ($pakai_supir === 'Ya') {
            $supir = $this->db
                ->where('id_supir', $id_supir)
                ->where('status', 'Tersedia')
                ->get('supir')
                ->row();

            if (!$supir) {
                $this->session->set_flashdata(
                    'error',
                    'Supir tidak tersedia. Silakan pilih supir lain.'
                );

                redirect('customer/pemesanan');
                return;
            }
        }

        // =====================================
        // HITUNG TOTAL HARGA
        // =====================================

        $lama_sewa = $mulai->diff($selesai)->days;

        if ($lama_sewa < 1) {
            $lama_sewa = 1;
        }

        $harga_normal = (float) $mobil->harga_harian * $lama_sewa;

        $biaya_luar_kota = 0;

        if ($luar_kota === 'Ya') {
            $biaya_luar_kota = $harga_normal * 0.20;
        }

        $total_harga = $harga_normal + $biaya_luar_kota;

        // =====================================
        // TRANSAKSI DATABASE
        // =====================================

        $this->db->trans_begin();

        // Cari data pelanggan berdasarkan akun login
        $pelanggan = $this->db
            ->where('id_user', $id_user)
            ->get('pelanggan')
            ->row();

        $data_pelanggan = [
            'id_user' => $id_user,
            'nama' => $nama,
            'nik' => $nik,
            'telepon' => $telepon,
            'alamat' => $alamat
        ];

        // Simpan atau perbarui pelanggan
        if ($pelanggan) {
            $id_pelanggan = $pelanggan->id_pelanggan;

            $this->db
                ->where('id_pelanggan', $id_pelanggan)
                ->update('pelanggan', $data_pelanggan);
        } else {
            $this->db->insert('pelanggan', $data_pelanggan);

            $id_pelanggan = $this->db->insert_id();
        }

        // Pastikan pelanggan berhasil disimpan
        if (empty($id_pelanggan) || $this->db->trans_status() === FALSE) {
            $error = $this->db->error();

            $this->db->trans_rollback();

            log_message(
                'error',
                'Gagal menyimpan pelanggan: ' . $error['message']
            );

            $this->session->set_flashdata(
                'error',
                'Data pelanggan gagal disimpan. Periksa struktur tabel pelanggan.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // =====================================
        // SIMPAN DATA PEMESANAN
        // =====================================

        $data_pemesanan = [
            'id_pelanggan' => $id_pelanggan,
            'nama_customer' => $nama,
            'id_mobil' => $id_mobil,
            'id_supir' => $id_supir,
            'tanggal_sewa' => $tanggal_sewa,
            'tanggal_kembali' => $tanggal_kembali,
            'total_harga' => $total_harga,
            'status' => 'Diproses',
            'luar_kota' => $luar_kota
        ];

        $this->db->insert('pemesanan', $data_pemesanan);

        $id_pemesanan = $this->db->insert_id();

        // Periksa hasil transaksi
        if (
            $this->db->trans_status() === FALSE ||
            empty($id_pemesanan)
        ) {
            $error = $this->db->error();

            $this->db->trans_rollback();

            log_message(
                'error',
                'Gagal menyimpan pemesanan: ' . $error['message']
            );

            $this->session->set_flashdata(
                'error',
                'Pemesanan gagal disimpan. Periksa struktur tabel pemesanan.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // Simpan transaksi
        $this->db->trans_commit();

        log_message(
            'info',
            'Pemesanan berhasil disimpan. ID: ' . $id_pemesanan
        );

        $this->session->set_flashdata(
            'success',
            'Pemesanan berhasil dikirim. Silakan menunggu persetujuan admin.'
        );

        redirect('customer/pemesanan');
    }

    // =====================================
    // HALAMAN PEMBAYARAN
    // Pembayaran dibuat setelah disetujui
    // =====================================

    public function pembayaran($id_pemesanan = NULL)
    {
        if (
            empty($id_pemesanan) ||
            !ctype_digit((string) $id_pemesanan)
        ) {
            show_404();
            return;
        }

        $id_user = $this->session->userdata('id');

        // Ambil pemesanan milik customer login
        $pemesanan = $this->db
            ->select('p.*, m.merk, m.tipe')
            ->from('pemesanan p')
            ->join(
                'pelanggan pl',
                'pl.id_pelanggan = p.id_pelanggan',
                'inner'
            )
            ->join(
                'mobil m',
                'm.id_mobil = p.id_mobil',
                'left'
            )
            ->where('p.id_pemesanan', $id_pemesanan)
            ->where('pl.id_user', $id_user)
            ->get()
            ->row();

        if (!$pemesanan) {
            show_404();
            return;
        }

        // Pembayaran hanya jika pemesanan disetujui
        if (strtolower(trim($pemesanan->status)) !== 'disetujui') {
            $this->session->set_flashdata(
                'error',
                'Pemesanan belum disetujui admin. Pembayaran belum tersedia.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // Cari pembayaran yang sudah ada
        $pembayaran = $this->db
            ->get_where('pembayaran', [
                'id_pemesanan' => $id_pemesanan
            ])
            ->row();

        // Buat pembayaran jika belum ada
        if (!$pembayaran) {
            $data_pembayaran = [
                'id_pemesanan' => $id_pemesanan,
                'status_pembayaran' => 'pending',
                'tanggal_bayar' => NULL,
                'bukti_pembayaran' => NULL
            ];

            $this->db->insert('pembayaran', $data_pembayaran);

            if ($this->db->affected_rows() < 1) {
                log_message(
                    'error',
                    'Gagal membuat data pembayaran: ' .
                    $this->db->error()['message']
                );

                $this->session->set_flashdata(
                    'error',
                    'Data pembayaran gagal dibuat.'
                );

                redirect('customer/pemesanan');
                return;
            }

            $pembayaran = $this->db
                ->get_where('pembayaran', [
                    'id_pemesanan' => $id_pemesanan
                ])
                ->row();
        }

        if (!$pembayaran) {
            $this->session->set_flashdata(
                'error',
                'Data pembayaran tidak ditemukan.'
            );

            redirect('customer/pemesanan');
            return;
        }

        $data['title'] = 'Pembayaran';
        $data['pemesanan'] = $pemesanan;
        $data['pembayaran'] = $pembayaran;

        $this->load->view('templates/header', $data);
        $this->load->view('customer/pembayaran', $data);
        $this->load->view('templates/footer');
    }

    // =====================================
    // UPLOAD BUKTI PEMBAYARAN
    // =====================================

    public function upload_bukti_pembayaran($id_pemesanan = NULL)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('customer/pemesanan');
            return;
        }

        if (
            empty($id_pemesanan) ||
            !ctype_digit((string) $id_pemesanan)
        ) {
            show_404();
            return;
        }

        $id_user = $this->session->userdata('id');

        // Pastikan pemesanan milik customer
        $pemesanan = $this->db
            ->select('p.*')
            ->from('pemesanan p')
            ->join(
                'pelanggan pl',
                'pl.id_pelanggan = p.id_pelanggan',
                'inner'
            )
            ->where('p.id_pemesanan', $id_pemesanan)
            ->where('pl.id_user', $id_user)
            ->get()
            ->row();

        if (!$pemesanan) {
            show_404();
            return;
        }

        if (strtolower(trim($pemesanan->status)) !== 'disetujui') {
            $this->session->set_flashdata(
                'error',
                'Pemesanan belum disetujui admin.'
            );

            redirect('customer/pemesanan');
            return;
        }

        // Ambil data pembayaran
        $pembayaran = $this->db
            ->get_where('pembayaran', [
                'id_pemesanan' => $id_pemesanan
            ])
            ->row();

        if (!$pembayaran) {
            $this->session->set_flashdata(
                'error',
                'Data pembayaran belum tersedia.'
            );

            redirect('customer/pembayaran/' . $id_pemesanan);
            return;
        }

        // Cegah upload ulang jika sudah diverifikasi
        if (
            strtolower(trim($pembayaran->status_pembayaran)) === 'verified' ||
            strtolower(trim($pembayaran->status_pembayaran)) === 'terverifikasi'
        ) {
            $this->session->set_flashdata(
                'error',
                'Pembayaran sudah diverifikasi admin.'
            );

            redirect('customer/pembayaran/' . $id_pemesanan);
            return;
        }

        if (empty($_FILES['bukti_pembayaran']['name'])) {
            $this->session->set_flashdata(
                'error',
                'Silakan pilih file bukti pembayaran.'
            );

            redirect('customer/pembayaran/' . $id_pemesanan);
            return;
        }

        // Folder upload
        $folder = FCPATH . 'uploads/bukti_pembayaran/';

        if (!is_dir($folder)) {
            if (!mkdir($folder, 0755, TRUE)) {
                $this->session->set_flashdata(
                    'error',
                    'Folder upload tidak dapat dibuat.'
                );

                redirect('customer/pembayaran/' . $id_pemesanan);
                return;
            }
        }

        // Konfigurasi upload
        $config = [
            'upload_path' => $folder,
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size' => 2048,
            'encrypt_name' => TRUE,
            'file_ext_tolower' => TRUE
        ];

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('bukti_pembayaran')) {
            $pesan_error = strip_tags(
                $this->upload->display_errors('', '')
            );

            $this->session->set_flashdata(
                'error',
                $pesan_error
            );

            redirect('customer/pembayaran/' . $id_pemesanan);
            return;
        }

        $upload = $this->upload->data();

        // Update data pembayaran
        $hasil = $this->db
            ->where('id_pembayaran', $pembayaran->id_pembayaran)
            ->update('pembayaran', [
                'status_pembayaran' => 'pending',
                'tanggal_bayar' => date('Y-m-d H:i:s'),
                'bukti_pembayaran' => $upload['file_name']
            ]);

        if ($hasil) {
            $this->session->set_flashdata(
                'success',
                'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.'
            );
        } else {
            // Hapus file jika gagal disimpan ke database
            if (file_exists($upload['full_path'])) {
                unlink($upload['full_path']);
            }

            log_message(
                'error',
                'Gagal menyimpan bukti pembayaran: ' .
                $this->db->error()['message']
            );

            $this->session->set_flashdata(
                'error',
                'Bukti pembayaran gagal disimpan.'
            );
        }

        redirect('customer/pembayaran/' . $id_pemesanan);
    }

    // =====================================
    // PROFIL CUSTOMER
    // =====================================

    public function profil()
    {
        $id_user = $this->session->userdata('id');

        $data['title'] = 'Profil Saya';

        $data['pelanggan'] = $this->db
            ->get_where('pelanggan', [
                'id_user' => $id_user
            ])
            ->row();

        $this->load->view('templates/header', $data);
        $this->load->view('customer/profil', $data);
        $this->load->view('templates/footer');
    }
}
