<?php
namespace App\Controller;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Response;

class AuthController {
    public function login(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';

        if ($username === '' || $password === '') {
            Response::json(false, 'Username dan password wajib diisi', null, 400);
        }

        $db = Database::getConnection();
        $sql = "SELECT u.id, u.id_role, u.username, u.password, u.nama, u.email, u.active,
                       r.nama_role, r.akses_kas
                FROM user u
                JOIN role r ON u.id_role = r.id
                WHERE u.username = :username
                LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if (!$user || !(password_verify($password, $user['password']) || $password === $user['password'])) {
            Response::json(false, 'Username atau password salah', null, 401);
        }

        if (!$user['active']) {
            Response::json(false, 'Akun tidak aktif', null, 403);
        }

        unset($user['password']);
        $user['id']           = (int) $user['id'];
        $user['id_user']      = $user['id'];
        $user['id_role']      = (int) $user['id_role'];
        $user['nama_lengkap'] = $user['nama'];
        $user['active']       = (bool) $user['active'];
        $user['akses_kas']    = (bool) $user['akses_kas'];
        $user['token']        = Auth::issueToken($user);

        Response::json(true, 'Login berhasil', $user);
    }
}
