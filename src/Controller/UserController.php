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
        Response::json(true, 'Data user berhasil dimuat', $this->service->getAll());
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_role']) || empty($data['username']) || empty($data['password']) || empty($data['nama'])) {
            Response::json(false, 'Role, username, password, dan nama wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'User berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'User berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $this->service->delete($id);
        Response::json(true, 'User berhasil dihapus');
    }
}
