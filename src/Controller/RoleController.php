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

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['nama_role'])) {
            Response::json(false, 'Nama role wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Role berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'Role berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $this->service->delete($id);
        Response::json(true, 'Role berhasil dihapus');
    }
}
