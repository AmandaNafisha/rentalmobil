<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('auth_model');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('auth/login');
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->auth_model->cek_login($username, $password);

        if ($user) {

            $data = [
                'id_user'  => $user->id,
                'nama'     => $user->nama,
                'username' => $user->username,
                'role'     => $user->role,
                'is_login' => TRUE
            ];

            $this->session->set_userdata($data);

            $this->auth_model->update_last_login($user->id);

            if ($user->role == 'admin') {
                redirect('admin/dashboard');
            } else {
                redirect('customer/dashboard');
            }

        } else {

            $this->session->set_flashdata(
                'error',
                'username atau password salah'
            );

            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();

        redirect('auth');
    }
}