
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // =========================
    // CEK USERNAME
    // =========================
    public function cek_username($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('users')
            ->row();
    }

    // =========================
    // AMBIL USER BERDASARKAN USERNAME
    // =========================
    public function get_user_by_username($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('users')
            ->row();
    }

    // =========================
    // AMBIL USER BERDASARKAN ID
    // =========================
    public function get_user_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('users')
            ->row();
    }

    // =========================
    // CEK LOGIN
    // =========================
    public function cek_login($username, $password)
    {
        $user = $this->get_user_by_username($username);

        if (!$user) {
            return FALSE;
        }

        $password_valid = FALSE;

        // Password hash modern
        if (password_verify($password, $user->password)) {
            $password_valid = TRUE;
        }

        // Dukungan password lama MD5
        elseif (
            strlen($user->password) === 32 &&
            md5($password) === $user->password
        ) {
            $password_valid = TRUE;

            // Upgrade password MD5 ke password_hash
            $password_baru = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $this->db
                ->where('id', $user->id)
                ->update('users', [
                    'password' => $password_baru
                ]);
        }

        if (!$password_valid) {
            return FALSE;
        }

        // Update waktu login
        $this->db
            ->where('id', $user->id)
            ->update('users', [
                'last_login' => date('Y-m-d H:i:s')
            ]);

        return $this->get_user_by_id($user->id);
    }

    // =========================
    // REGISTRASI CUSTOMER
    // HANYA SIMPAN KE TABEL USERS
    // =========================
    public function register($data)
    {
        $data_user = [
            'nama'     => $data['nama'],
            'username' => $data['username'],
            'password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),
            'role'     => 'customer'
        ];

        $this->db->trans_begin();

        // Simpan akun hanya ke tabel users
        $this->db->insert('users', $data_user);

        if ($this->db->affected_rows() !== 1) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $id_user = $this->db->insert_id();

        if (!$id_user || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();

        return $id_user;
    }

    // =========================
    // REGISTRASI USER ONLY
    // UNTUK CONTROLLER AUTH BARU
    // =========================
    public function register_user_only($data)
    {
        return $this->register($data);
    }
}
