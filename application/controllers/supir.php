
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supir extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('is_login')) {
            redirect('auth');
        }

        // Cek hak akses admin
        if ($this->session->userdata('role') != 'admin') {
            redirect('dashboard');
        }

        // Load model
        $this->load->model('Supir_model');
    }

    // Template halaman admin
    private function load_template($view, $data = [])
    {
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }

    // Halaman utama data supir
    public function index()
    {
        $data['title'] = 'Data Supir';
        $data['supir'] = $this->Supir_model->get_all();

        $this->load_template('admin/supir/index', $data);
    }

    // Alias URL /supir/supir
    public function supir()
    {
        redirect('supir');
    }

    // Form tambah supir
    public function tambah()
    {
        $data['title'] = 'Tambah Supir';

        $this->load_template('admin/supir/tambah', $data);
    }

    // Simpan data supir
    public function simpan()
    {
        $data = [
            'nama'    => trim($this->input->post('nama', TRUE)),
            'telepon' => trim($this->input->post('telepon', TRUE)),
            'alamat'  => trim($this->input->post('alamat', TRUE)),
            'status'  => $this->input->post('status', TRUE)
        ];

        // Validasi data kosong
        if (
            empty($data['nama']) ||
            empty($data['telepon']) ||
            empty($data['alamat']) ||
            empty($data['status'])
        ) {
            $this->session->set_flashdata(
                'error',
                'Semua data supir wajib diisi!'
            );

            redirect('supir/tambah');
            return;
        }

        // Validasi status
        if (!in_array($data['status'], ['Tersedia', 'Tidak Tersedia'], TRUE)) {
            $this->session->set_flashdata(
                'error',
                'Status supir tidak valid!'
            );

            redirect('supir/tambah');
            return;
        }

        // Simpan ke database
        $this->Supir_model->insert($data);

        $this->session->set_flashdata(
            'success',
            'Data supir berhasil ditambahkan!'
        );

        redirect('supir');
    }

    // Form edit supir
    public function edit($id)
    {
        $data['title'] = 'Edit Supir';
        $data['supir'] = $this->Supir_model->get_by_id($id);

        if (!$data['supir']) {
            show_404();
        }

        $this->load_template('admin/supir/edit', $data);
    }

    // Update data supir
    public function update($id)
    {
        $supir = $this->Supir_model->get_by_id($id);

        if (!$supir) {
            show_404();
        }

        $data = [
            'nama'    => trim($this->input->post('nama', TRUE)),
            'telepon' => trim($this->input->post('telepon', TRUE)),
            'alamat'  => trim($this->input->post('alamat', TRUE)),
            'status'  => $this->input->post('status', TRUE)
        ];

        // Validasi data kosong
        if (
            empty($data['nama']) ||
            empty($data['telepon']) ||
            empty($data['alamat']) ||
            empty($data['status'])
        ) {
            $this->session->set_flashdata(
                'error',
                'Semua data supir wajib diisi!'
            );

            redirect('supir/edit/' . $id);
            return;
        }

        // Validasi status
        if (!in_array($data['status'], ['Tersedia', 'Tidak Tersedia'], TRUE)) {
            $this->session->set_flashdata(
                'error',
                'Status supir tidak valid!'
            );

            redirect('supir/edit/' . $id);
            return;
        }

        // Update database
        $this->Supir_model->update($id, $data);

        $this->session->set_flashdata(
            'success',
            'Data supir berhasil diperbarui!'
        );

        redirect('supir');
    }

    // Hapus data supir
    public function hapus($id)
    {
        $supir = $this->Supir_model->get_by_id($id);

        if (!$supir) {
            show_404();
        }

        $this->Supir_model->delete($id);

        $this->session->set_flashdata(
            'success',
            'Data supir berhasil dihapus!'
        );

        redirect('supir');
    }
}
