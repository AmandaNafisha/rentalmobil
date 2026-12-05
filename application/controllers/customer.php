
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');

        // Cek login
        if (!$this->session->userdata('is_login')) {
            redirect('auth');
        }

        // Cek role customer
        if ($this->session->userdata('role') != 'customer') {
            redirect('auth');
        }
    }

    // =========================
    // DASHBOARD CUSTOMER
    // =========================
    public function index()
    {
        redirect('customer/dashboard');
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard Customer';

        $this->load->view('templates/header', $data);
        $this->load->view('customer/dashboard');
        $this->load->view('templates/footer');
    }

    // =========================
    // DAFTAR MOBIL
    // =========================
    public function mobil()
    {
        $data['title'] = 'Daftar Mobil';

        $data['mobil'] = $this->db
            ->where('status', 'Tersedia')
            ->get('mobil')
            ->result();

        $this->load->view('templates/header', $data);
        $this->load->view('customer/mobil', $data);
        $this->load->view('templates/footer');
    }

    // =========================
    // HALAMAN PEMESANAN
    // =========================
    public function pemesanan()
    {
        $id_user = $this->session->userdata('id');

        // Ambil data pelanggan berdasarkan akun login
        $data['pelanggan'] = $this->db
            ->get_where('pelanggan', [
                'id_user' => $id_user
            ])
            ->row();

        // Ambil mobil tersedia
        $data['mobil'] = $this->db
            ->where('status', 'Tersedia')
            ->get('mobil')
            ->result();

        // Ambil supir tersedia
        $data['supir'] = $this->db
            ->where('status', 'Tersedia')
            ->get('supir')
            ->result();

        $data['title'] = 'Pemesanan Mobil';

        // View ini sudah memiliki HTML lengkap
        $this->load->view('customer/pemesanan', $data);
    }

    // =========================
    // PROSES PEMESANAN
    // =========================
    
public function proses_pemesanan()
{
    $id_user = $this->session->userdata('id');

    // Pastikan ID akun tersedia
    if (empty($id_user)) {
        $this->session->set_flashdata('error', 'Sesi login tidak ditemukan. Silakan login kembali.');
        redirect('auth');
        return;
    }

    // Ambil input form
    $nama_customer   = trim($this->input->post('nama_customer', TRUE));
    $nik             = trim($this->input->post('nik', TRUE));
    $telepon         = trim($this->input->post('telepon', TRUE));
    $alamat          = trim($this->input->post('alamat', TRUE));
    $id_mobil        = $this->input->post('id_mobil', TRUE);
    $tanggal_sewa    = $this->input->post('tanggal_sewa', TRUE);
    $tanggal_kembali = $this->input->post('tanggal_kembali', TRUE);
    $pakai_supir     = $this->input->post('pakai_supir', TRUE);
    $luar_kota       = $this->input->post('luar_kota', TRUE);

    $id_supir = ($pakai_supir === 'Ya')
        ? $this->input->post('id_supir', TRUE)
        : NULL;

    // Validasi input
    if (
        empty($nama_customer) ||
        empty($nik) ||
        empty($telepon) ||
        empty($alamat) ||
        empty($id_mobil) ||
        empty($tanggal_sewa) ||
        empty($tanggal_kembali) ||
        !in_array($pakai_supir, ['Ya', 'Tidak'], TRUE) ||
        !in_array($luar_kota, ['Ya', 'Tidak'], TRUE)
    ) {
        $this->session->set_flashdata('error', 'Lengkapi semua data pemesanan.');
        redirect('customer/pemesanan');
        return;
    }

    if (!preg_match('/^[0-9]{16}$/', $nik)) {
        $this->session->set_flashdata('error', 'NIK harus terdiri dari 16 angka.');
        redirect('customer/pemesanan');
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
        $selesai <= $mulai ||
        $tanggal_sewa < date('Y-m-d')
    ) {
        $this->session->set_flashdata('error', 'Tanggal pemesanan tidak valid.');
        redirect('customer/pemesanan');
        return;
    }

    // Ambil mobil
    $mobil = $this->db->get_where('mobil', [
        'id_mobil' => $id_mobil,
        'status' => 'Tersedia'
    ])->row();

    if (!$mobil) {
        $this->session->set_flashdata('error', 'Mobil tidak tersedia.');
        redirect('customer/pemesanan');
        return;
    }

    // Validasi supir
    if ($pakai_supir === 'Ya') {
        if (empty($id_supir)) {
            $this->session->set_flashdata('error', 'Silakan pilih supir.');
            redirect('customer/pemesanan');
            return;
        }

        $supir = $this->db->get_where('supir', [
            'id_supir' => $id_supir,
            'status' => 'Tersedia'
        ])->row();

        if (!$supir) {
            $this->session->set_flashdata('error', 'Supir tidak tersedia.');
            redirect('customer/pemesanan');
            return;
        }
    }

    // Hitung harga
    $lama_sewa = $mulai->diff($selesai)->days;
    $harga_normal = (float) $mobil->harga_harian * $lama_sewa;
    $biaya_luar_kota = ($luar_kota === 'Ya')
        ? $harga_normal * 0.20
        : 0;

    $total_harga = $harga_normal + $biaya_luar_kota;

    // Ambil data pelanggan
    $pelanggan = $this->db->get_where('pelanggan', [
        'id_user' => $id_user
    ])->row();

    // Matikan database debug sementara agar error bisa ditangkap
    $debug_lama = $this->db->db_debug;
    $this->db->db_debug = FALSE;

    // Mulai transaksi
    $this->db->trans_begin();

    // Simpan data pelanggan
    $data_pelanggan = [
        'id_user' => $id_user,
        'nama' => $nama_customer,
        'nik' => $nik,
        'telepon' => $telepon,
        'alamat' => $alamat
    ];

    if (!$pelanggan) {
        $hasil = $this->db->insert('pelanggan', $data_pelanggan);

        if (!$hasil) {
            $error = $this->db->error();
            $this->db->trans_rollback();
            $this->db->db_debug = $debug_lama;

            log_message('error', 'Gagal menyimpan pelanggan: ' . $error['message']);

            $this->session->set_flashdata(
                'error',
                'Gagal menyimpan data pelanggan: ' . $error['message']
            );

            redirect('customer/pemesanan');
            return;
        }

        $id_pelanggan = $this->db->insert_id();

    } else {
        $hasil = $this->db
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->update('pelanggan', $data_pelanggan);

        if (!$hasil) {
            $error = $this->db->error();
            $this->db->trans_rollback();
            $this->db->db_debug = $debug_lama;

            log_message('error', 'Gagal memperbarui pelanggan: ' . $error['message']);

            $this->session->set_flashdata(
                'error',
                'Gagal memperbarui data pelanggan: ' . $error['message']
            );

            redirect('customer/pemesanan');
            return;
        }

        $id_pelanggan = $pelanggan->id_pelanggan;
    }
   // Simpan data pemesanan
$data_pemesanan = [
    'id_pelanggan'   => $id_pelanggan,
    'nama_customer'  => $nama_customer,
    'id_mobil'       => $id_mobil,
    'id_supir'       => $id_supir,
    'tanggal_sewa'   => $tanggal_sewa,
    'tanggal_kembali'=> $tanggal_kembali,
    'total_harga'    => $total_harga,
    'status'         => 'Diproses',
    'luar_kota'      => $luar_kota
];

$hasil = $this->db->insert('pemesanan', $data_pemesanan);

    if (!$hasil) {
        $error = $this->db->error();
        $this->db->trans_rollback();
        $this->db->db_debug = $debug_lama;

        log_message('error', 'Gagal menyimpan pemesanan: ' . $error['message']);

        $this->session->set_flashdata(
            'error',
            'Gagal menyimpan pemesanan: ' . $error['message']
        );

        redirect('customer/pemesanan');
        return;
    }

    $id_pemesanan = $this->db->insert_id();

$data_pembayaran = [
    'id_pemesanan' => $id_pemesanan,
    'status_pembayaran' => 'Pending',
    'tanggal_bayar' => NULL,
    'bukti_pembayaran' => NULL
];

    $hasil = $this->db->insert('pembayaran', $data_pembayaran);

    if (!$hasil) {
        $error = $this->db->error();
        $this->db->trans_rollback();
        $this->db->db_debug = $debug_lama;

        log_message('error', 'Gagal membuat pembayaran: ' . $error['message']);

        $this->session->set_flashdata(
            'error',
            'Pemesanan belum selesai karena data pembayaran gagal disimpan: ' . $error['message']
        );

        redirect('customer/pemesanan');
        return;
    }

    // Periksa transaksi
    if ($this->db->trans_status() === FALSE) {
        $error = $this->db->error();
        $this->db->trans_rollback();
        $this->db->db_debug = $debug_lama;

        $this->session->set_flashdata(
            'error',
            'Transaksi gagal: ' . $error['message']
        );

        redirect('customer/pemesanan');
        return;
    }

    // Selesaikan transaksi
    $this->db->trans_commit();
    $this->db->db_debug = $debug_lama;

    $this->session->set_flashdata(
        'success',
        'Pemesanan berhasil disimpan. Silakan lanjutkan ke pembayaran.'
    );

    redirect('customer/pembayaran/' . $id_pemesanan);
}


    // =========================
    // HALAMAN PEMBAYARAN
    // =========================
    public function pembayaran($id_pemesanan)
{
    $id_user = $this->session->userdata('id');

    $data['title'] = 'Pembayaran';

    $data['pemesanan'] = $this->db
        ->select('pemesanan.*, mobil.merk, mobil.tipe')
        ->from('pemesanan')
        ->join(
            'pelanggan',
            'pelanggan.id_pelanggan = pemesanan.id_pelanggan'
        )
        ->join(
            'mobil',
            'mobil.id_mobil = pemesanan.id_mobil',
            'left'
        )
        ->where('pemesanan.id_pemesanan', $id_pemesanan)
        ->where('pelanggan.id_user', $id_user)
        ->get()
        ->row();

    if (!$data['pemesanan']) {
        show_404();
        return;
    }

    $data['pembayaran'] = $this->db
        ->get_where('pembayaran', [
            'id_pemesanan' => $id_pemesanan
        ])
        ->row();

    if (!$data['pembayaran']) {
        show_404();
        return;
    }

    $this->load->view('templates/header', $data);
    $this->load->view('customer/pembayaran', $data);
    $this->load->view('templates/footer');
}

    // =========================
    // UPLOAD BUKTI PEMBAYARAN
    // =========================
    public function upload_bukti_pembayaran($id_pemesanan)
    {
        $id_user = $this->session->userdata('id');

        // Pastikan pemesanan milik customer login
        $pemesanan = $this->db
            ->select('pemesanan.*')
            ->from('pemesanan')
            ->join(
                'pelanggan',
                'pelanggan.id_pelanggan = pemesanan.id_pelanggan'
            )
            ->where('pemesanan.id_pemesanan', $id_pemesanan)
            ->where('pelanggan.id_user', $id_user)
            ->get()
            ->row();

        if (!$pemesanan) {
            show_404();
            return;
        }

        // Pembayaran hanya setelah disetujui admin
        if (strtolower($pemesanan->status) !== 'disetujui') {
            $this->session->set_flashdata(
                'error',
                'Pemesanan belum disetujui admin.'
            );

            redirect('customer/pembayaran/' . $id_pemesanan);
            return;
        }

        // Ambil data pembayaran
        $pembayaran = $this->db
            ->get_where('pembayaran', [
                'id_pemesanan' => $id_pemesanan
            ])
            ->row();

        if (!$pembayaran) {
            show_404();
            return;
        }

        if (strtolower($pembayaran->status_pembayaran) === 'verified') {
            $this->session->set_flashdata(
                'error',
                'Pembayaran sudah terverifikasi.'
            );

            redirect('customer/pembayaran/' . $id_pemesanan);
            return;
        }

        // Pastikan folder upload tersedia
        $folder = FCPATH . 'uploads/bukti_pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, TRUE);
        }

        // Konfigurasi upload
        $config['upload_path']   = $folder;
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload');
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('bukti_pembayaran')) {
            $this->session->set_flashdata(
                'error',
                strip_tags($this->upload->display_errors('', ''))
            );

            redirect('customer/pembayaran/' . $id_pemesanan);
            return;
        }

        $upload = $this->upload->data();

        // Update pembayaran
        $data_update = [
            'status_pembayaran' => 'pending',
            'tanggal_bayar'     => date('Y-m-d'),
            'bukti_pembayaran'  => $upload['file_name']
        ];

        $this->db
            ->where('id_pembayaran', $pembayaran->id_pembayaran)
            ->update('pembayaran', $data_update);

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata(
                'error',
                'Bukti pembayaran gagal disimpan.'
            );
        } else {
            $this->session->set_flashdata(
                'success',
                'Bukti pembayaran berhasil dikirim. Silakan menunggu verifikasi admin.'
            );
        }

        redirect('customer/pembayaran/' . $id_pemesanan);
    }

    // =========================
    // PROFIL CUSTOMER
    // =========================
    public function profil()
    {
        $data['title'] = 'Profil Saya';

        $id_user = $this->session->userdata('id');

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
