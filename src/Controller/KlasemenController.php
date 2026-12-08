<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\KlasemenService;

class KlasemenController {
    private KlasemenService $service;

    public function __construct() {
        $this->service = new KlasemenService();
    }

    public function index(): void {
        Response::json(true, 'Data klasemen berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data klasemen tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail klasemen berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_fase']) || empty($data['id_tim'])) {
            Response::json(false, 'ID fase dan ID tim wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Data klasemen berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_fase']) || empty($data['id_tim'])) {
            Response::json(false, 'ID fase dan ID tim wajib diisi', null, 400);
        }
        $ok = $this->service->update($id, $data);
        if (!$ok) {
            Response::json(false, 'Data klasemen tidak ditemukan', null, 404);
        }
        Response::json(true, 'Data klasemen berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $ok = $this->service->delete($id);
        if (!$ok) {
            Response::json(false, 'Data klasemen tidak ditemukan', null, 404);
        }
        Response::json(true, 'Data klasemen berhasil dihapus');
    }
}
