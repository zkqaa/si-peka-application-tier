<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\UserService;

class UserController {
    private UserService $service;

    public function __construct() {
        $this->service = new UserService();
    }

    public function index(): void {
        $q = $_GET['q'] ?? null;
        Response::json(true, 'Data user berhasil dimuat', $this->service->getAll($q));
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data user tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail user berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $nama = trim($data['nama_lengkap'] ?? $data['nama'] ?? '');
        if (empty($data['id_role']) || empty(trim($data['username'] ?? '')) || $nama === '' || empty($data['password'])) {
            Response::json(false, 'Role, username, nama lengkap, dan password wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'User berhasil ditambahkan', ['id' => $id, 'id_user' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $nama = trim($data['nama_lengkap'] ?? $data['nama'] ?? '');
        if (empty($data['id_role']) || empty(trim($data['username'] ?? '')) || $nama === '') {
            Response::json(false, 'Role, username, dan nama lengkap wajib diisi', null, 400);
        }
        if (!$this->service->update($id, $data)) {
            Response::json(false, 'Data user tidak ditemukan', null, 404);
        }
        Response::json(true, 'User berhasil diperbarui', ['id' => $id, 'id_user' => $id]);
    }

    public function destroy(int $id): void {
        if (!$this->service->delete($id)) {
            Response::json(false, 'Data user tidak ditemukan', null, 404);
        }
        Response::json(true, 'User berhasil dihapus');
    }
}
