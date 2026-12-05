
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Auth_model', 'auth_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // =========================
    // HALAMAN LOGIN
    // =========================
    public function index()
    {
        if ($this->session->userdata('is_login')) {
            $this->redirect_role();
            return;
        }

        $this->load->view('auth/login');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function login()
    {
        if ($this->session->userdata('is_login')) {
            $this->redirect_role();
            return;
        }

        $username = trim($this->input->post('username', TRUE));
        $password = $this->input->post('password');

        if (empty($username) || empty($password)) {
            $this->session->set_flashdata(
                'error',
                'Username dan password wajib diisi.'
            );

            redirect('auth');
            return;
        }

        $user = $this->auth_model->cek_login($username, $password);

        if ($user) {

            // Membuat session login
            $session_data = [
                'id'       => $user->id_user,
                'nama'     => $user->nama,
                'username' => $user->username,
                'role'     => $user->role,
                'is_login' => TRUE
            ];

            $this->session->set_userdata($session_data);

            // Arahkan sesuai role
            $this->redirect_role();

        } else {

            $this->session->set_flashdata(
                'error',
                'Username atau password salah.'
            );

            redirect('auth');
        }
    }

    // =========================
    // HALAMAN REGISTRASI
    // =========================
    public function register()
    {
        if ($this->session->userdata('is_login')) {
            $this->redirect_role();
            return;
        }

        $this->load->view('auth/register');
    }

    // =========================
    // PROSES REGISTRASI
    // =========================
    public function proses_register()
    {
        if ($this->session->userdata('is_login')) {
            $this->redirect_role();
            return;
        }

        $nama = trim($this->input->post('nama', TRUE));
        $username = trim($this->input->post('username', TRUE));
        $password = $this->input->post('password');
        $password_confirm = $this->input->post('password_confirm');

        // Validasi nama
        $this->form_validation->set_rules(
            'nama',
            'Nama lengkap',
            'required|trim'
        );

        // Validasi username
        $this->form_validation->set_rules(
            'username',
            'Username',
            'required|trim|min_length[4]|max_length[30]'
        );

        // Validasi password
        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[6]'
        );

        // Validasi konfirmasi password
        $this->form_validation->set_rules(
            'password_confirm',
            'Konfirmasi password',
            'required|matches[password]'
        );

        // Jalankan validasi
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/register');
            return;
        }

        // Cek username sudah digunakan atau belum
        if ($this->auth_model->cek_username($username)) {
            $this->session->set_flashdata(
                'error',
                'Username sudah digunakan. Silakan gunakan username lain.'
            );

            redirect('auth/register');
            return;
        }

        // Data akun customer
        $data = [
            'nama'     => $nama,
            'username' => $username,
            'password' => $password
        ];

        // Simpan akun ke database
        if ($this->auth_model->register($data)) {

            // Ambil data akun yang baru dibuat
            $user = $this->auth_model->get_user_by_username($username);

            if (!$user) {
                $this->session->set_flashdata(
                    'error',
                    'Akun berhasil dibuat, tetapi data akun gagal dibaca. Silakan login.'
                );

                redirect('auth');
                return;
            }

            // Buat session login otomatis
$session_data = [
    'id'       => $user->id_user,
    'nama'     => $user->nama,
    'username' => $user->username,
    'role'     => $user->role,
    'is_login' => TRUE
];

$this->session->set_userdata($session_data);

// Kembali ke Home setelah registrasi
redirect('home');

        } else {

            $this->session->set_flashdata(
                'error',
                'Registrasi gagal. Silakan coba kembali.'
            );

            redirect('auth/register');
        }
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        $this->session->sess_destroy();

        redirect('home');
    }

    // =========================
    // REDIRECT BERDASARKAN ROLE
    // =========================
    private function redirect_role()
{
    $role = $this->session->userdata('role');

    if ($role === 'admin') {
        redirect('admin');
    } elseif ($role === 'customer') {
        redirect('home');
    } else {
        redirect('auth');
    }
}
}
