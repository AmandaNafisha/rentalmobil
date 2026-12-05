
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');
        $this->load->library('upload');

        if (!$this->session->userdata('is_login')) {
            redirect('auth');
        }

        if ($this->session->userdata('role') != 'customer') {
            redirect('auth');
        }
    }

    // Menampilkan halaman pembayaran
    public function index($id_pemesanan = null)
    {
        if (!$id_pemesanan) {
            redirect('customer');
        }

        $id_user = $this->session->userdata('id');

        // Mengambil data pemesanan
        $data['pemesanan'] = $this->db
            ->select('p.*, m.merk, m.tipe')
            ->from('pemesanan p')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan')
            ->join('mobil m', 'm.id_mobil = p.id_mobil')
            ->where('p.id_pemesanan', $id_pemesanan)
            ->where('pl.id_user', $id_user)
            ->get()
            ->row();

        if (!$data['pemesanan']) {
            show_404();
        }

        // Mengambil data pembayaran
        $data['pembayaran'] = $this->db
            ->where('id_pemesanan', $id_pemesanan)
            ->get('pembayaran')
            ->row();

        if (!$data['pembayaran']) {
            show_error('Data pembayaran belum tersedia.');
        }

        // Memanggil view customer
        $this->load->view('templates/header');
        $this->load->view('customer/pembayaran', $data);
        $this->load->view('templates/footer');
    }

    // Upload bukti pembayaran
    public function upload_bukti($id_pemesanan)
    {
        $id_user = $this->session->userdata('id');

        // Memastikan pemesanan milik customer yang login
        $pemesanan = $this->db
            ->select('p.*')
            ->from('pemesanan p')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan')
            ->where('p.id_pemesanan', $id_pemesanan)
            ->where('pl.id_user', $id_user)
            ->get()
            ->row();

        if (!$pemesanan) {
            show_404();
        }

        // Upload hanya jika pemesanan disetujui
        if (strtolower($pemesanan->status) != 'disetujui') {
            $this->session->set_flashdata(
                'error',
                'Pemesanan belum disetujui admin.'
            );

            redirect('pembayaran/index/' . $id_pemesanan);
        }

        $pembayaran = $this->db
            ->where('id_pemesanan', $id_pemesanan)
            ->get('pembayaran')
            ->row();

        if (!$pembayaran) {
            show_error('Data pembayaran tidak ditemukan.');
        }

        $upload_path = FCPATH . 'uploads/bukti_pembayaran/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('bukti_pembayaran')) {
            $this->session->set_flashdata(
                'error',
                $this->upload->display_errors('', '')
            );

            redirect('pembayaran/index/' . $id_pemesanan);
        }

        $upload_data = $this->upload->data();

        // Menghapus bukti lama jika ada
        if (!empty($pembayaran->bukti_pembayaran)) {
            $file_lama = $upload_path . $pembayaran->bukti_pembayaran;

            if (file_exists($file_lama)) {
                unlink($file_lama);
            }
        }

       // Menyimpan bukti pembayaran
$this->db
    ->where('id_pemesanan', $id_pemesanan)
    ->update('pembayaran', [
        'bukti_pembayaran'  => $upload_data['file_name'],
        'tanggal_bayar'     => date('Y-m-d H:i:s'),
        'status_pembayaran' => 'pending'
    ]);

        $this->session->set_flashdata(
            'success',
            'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.'
        );

        redirect('pembayaran/index/' . $id_pemesanan);
    }
}
