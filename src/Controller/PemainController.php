<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\PemainService;

class PemainController {
    private PemainService $service;

    public function __construct() {
        $this->service = new PemainService();
    }

    public function index(): void {
        Response::json(true, 'Data pemain berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data pemain tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail pemain berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_tim']) || empty(trim($data['nickname'] ?? '')) || empty(trim($data['nama_lengkap'] ?? '')) || empty(trim($data['role_ingame'] ?? ''))) {
            Response::json(false, 'ID tim, nickname, nama lengkap, dan role in-game wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Pemain berhasil ditambahkan', ['id' => $id, 'id_pemain' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_tim']) || empty(trim($data['nickname'] ?? '')) || empty(trim($data['nama_lengkap'] ?? '')) || empty(trim($data['role_ingame'] ?? ''))) {
            Response::json(false, 'ID tim, nickname, nama lengkap, dan role in-game wajib diisi', null, 400);
        }
        if (!$this->service->update($id, $data)) {
            Response::json(false, 'Data pemain tidak ditemukan', null, 404);
        }
        Response::json(true, 'Pemain berhasil diperbarui', ['id' => $id, 'id_pemain' => $id]);
    }

    public function destroy(int $id): void {
        if (!$this->service->delete($id)) {
            Response::json(false, 'Data pemain tidak ditemukan', null, 404);
        }
        Response::json(true, 'Pemain berhasil dihapus');
    }
}
