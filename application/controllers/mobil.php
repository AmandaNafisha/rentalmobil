<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mobil extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('mobil_model');
    }

    public function index()
    {
        $data['mobil'] = $this->mobil_model->get_all();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar_admin');
        $this->load->view('admin/mobil/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar_admin');
        $this->load->view('admin/mobil/tambah');
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $data = array(
            'merk'              => $this->input->post('merk'),
            'tipe'              => $this->input->post('tipe'),
            'plat_nomor'        => $this->input->post('plat_nomor'),
            'tahun'             => $this->input->post('tahun'),
            'status'            => $this->input->post('status'),
            'transmisi'         => $this->input->post('transmisi'),
            'kapasitas_kursi'   => $this->input->post('kapasitas_kursi'),
            'bahan_bakar'       => $this->input->post('bahan_bakar'),
            'harga_harian'      => $this->input->post('harga_harian'),
            'harga_mingguan'    => $this->input->post('harga_mingguan'),
            'harga_bulanan'     => $this->input->post('harga_bulanan')
        );

        $this->mobil_model->insert($data);
        redirect('mobil');
    }

    public function edit($id_mobil)
    {
        $data['mobil'] = $this->mobil_model->get_by_id($id_mobil);

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar_admin');
        $this->load->view('admin/mobil/edit', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $id_mobil = $this->input->post('id_mobil');

        $data = array(
            'merk'              => $this->input->post('merk'),
            'tipe'              => $this->input->post('tipe'),
            'plat_nomor'        => $this->input->post('plat_nomor'),
            'tahun'             => $this->input->post('tahun'),
            'status'            => $this->input->post('status'),
            'transmisi'         => $this->input->post('transmisi'),
            'kapasitas_kursi'   => $this->input->post('kapasitas_kursi'),
            'bahan_bakar'       => $this->input->post('bahan_bakar'),
            'harga_harian'      => $this->input->post('harga_harian'),
            'harga_mingguan'    => $this->input->post('harga_mingguan'),
            'harga_bulanan'     => $this->input->post('harga_bulanan')
        );

        $this->mobil_model->update($id_mobil, $data);
        redirect('mobil');
    }

    public function hapus($id_mobil)
    {
        $this->mobil_model->delete($id_mobil);
        redirect('mobil');
    }
}