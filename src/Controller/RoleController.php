<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\RoleService;

class RoleController {
    private RoleService $service;

    public function __construct() {
        $this->service = new RoleService();
    }

    public function index(): void {
        Response::json(true, 'Data role berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data role tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail role berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty(trim($data['nama_role'] ?? ''))) {
            Response::json(false, 'Nama role wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Role berhasil ditambahkan', ['id' => $id, 'id_role' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty(trim($data['nama_role'] ?? ''))) {
            Response::json(false, 'Nama role wajib diisi', null, 400);
        }
        if (!$this->service->update($id, $data)) {
            Response::json(false, 'Data role tidak ditemukan', null, 404);
        }
        Response::json(true, 'Role berhasil diperbarui', ['id' => $id, 'id_role' => $id]);
    }

    public function destroy(int $id): void {
        if (!$this->service->delete($id)) {
            Response::json(false, 'Data role tidak ditemukan', null, 404);
        }
        Response::json(true, 'Role berhasil dihapus');
    }
}
