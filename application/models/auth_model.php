
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Mengecek username
    public function cek_username($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('users')
            ->num_rows() > 0;
    }

    // Mengambil user berdasarkan username
    public function get_user_by_username($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('users')
            ->row();
    }

    // Proses login
    public function cek_login($username, $password)
    {
        $user = $this->get_user_by_username($username);

        if (!$user) {
            return false;
        }

        if (password_verify($password, $user->password)) {
            return $user;
        }

        // Kompatibilitas password MD5 lama
        if (md5($password) === $user->password) {

            $password_baru = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $this->db
                ->where('username', $username)
                ->update('users', [
                    'password' => $password_baru
                ]);

            $user->password = $password_baru;

            return $user;
        }

        return false;
    }

    // Registrasi akun sekaligus membuat data pelanggan
    public function register($data)
    {
        $this->db->trans_begin();

        // Simpan akun ke tabel users
        $data_user = [
            'nama'     => trim($data['nama']),
            'username' => trim($data['username']),
            'password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),
            'role'     => 'customer'
        ];

        $this->db->insert('users', $data_user);

        $id_user = $this->db->insert_id();

        if (!$id_user) {
            $this->db->trans_rollback();
            return false;
        }

        // Buat data pelanggan dengan ID akun yang sama
        $data_pelanggan = [
            'id_user' => $id_user,
            'nama'    => trim($data['nama']),
            'alamat'  => '',
            'telepon' => '',
            'nik'     => ''
        ];

        $this->db->insert('pelanggan', $data_pelanggan);

        // Periksa transaksi
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();

        return true;
    }
}
