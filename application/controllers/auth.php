
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Auth_model', 'auth_model');
        $this->load->library(['session', 'form_validation']);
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

        $user = $this->auth_model->cek_login(
            $username,
            $password
        );

        if (!$user) {
            $this->session->set_flashdata(
                'error',
                'Username atau password salah.'
            );
            redirect('auth');
            return;
        }

        // Regenerate session
        $this->session->sess_regenerate(TRUE);

        $session_data = [
            'id'       => $user->id,
            'nama'     => $user->nama,
            'username' => $user->username,
            'role'     => $user->role,
            'is_login' => TRUE
        ];

        $this->session->set_userdata($session_data);

        $this->redirect_role();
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
    // PROSES REGISTRASI CUSTOMER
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

        // Validasi nama
        $this->form_validation->set_rules(
            'nama',
            'Nama lengkap',
            'required|trim|max_length[100]'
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

        // Konfirmasi password
        $this->form_validation->set_rules(
            'password_confirm',
            'Konfirmasi password',
            'required|matches[password]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register');
            return;
        }

        // Periksa username
        if ($this->auth_model->cek_username($username)) {
            $this->session->set_flashdata(
                'error',
                'Username sudah digunakan. Silakan gunakan username lain.'
            );

            redirect('auth/register');
            return;
        }

        // ==================================
        // SIMPAN HANYA KE TABEL USERS
        // TIDAK MENYIMPAN KE TABEL PELANGGAN
        // ==================================
        $data = [
            'nama'     => $nama,
            'username' => $username,
            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),
            'role'     => 'customer'
        ];

        $hasil = $this->auth_model->register_user_only($data);

        if ($hasil === FALSE) {
            log_message(
                'error',
                'Registrasi customer gagal: ' .
                $this->db->last_query()
            );

            $this->session->set_flashdata(
                'error',
                'Registrasi gagal. Silakan coba kembali.'
            );

            redirect('auth/register');
            return;
        }

        // Ambil akun yang baru dibuat
        $user = $this->auth_model->get_user_by_id($hasil);

        if (!$user) {
            $this->session->set_flashdata(
                'error',
                'Akun tersimpan, tetapi data login gagal dibaca.'
            );

            redirect('auth');
            return;
        }

        // Login otomatis
        $this->session->sess_regenerate(TRUE);

        $session_data = [
            'id'       => $user->id,
            'nama'     => $user->nama,
            'username' => $user->username,
            'role'     => $user->role,
            'is_login' => TRUE
        ];

        $this->session->set_userdata($session_data);

        $this->session->set_flashdata(
            'success',
            'Registrasi berhasil. Selamat datang di ARTA Rental Mobil.'
        );

        redirect('home');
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
