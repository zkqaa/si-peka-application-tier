<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\PengaturanTurnamenService;

class PengaturanTurnamenController {
    private PengaturanTurnamenService $service;

    public function __construct() {
        $this->service = new PengaturanTurnamenService();
    }

    public function index(): void {
        Response::json(true, 'Data pengaturan turnamen berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data pengaturan turnamen tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail pengaturan turnamen berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_game']) || empty(trim($data['nama_turnamen'] ?? ''))) {
            Response::json(false, 'ID game dan nama turnamen wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Pengaturan turnamen berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_game']) || empty(trim($data['nama_turnamen'] ?? ''))) {
            Response::json(false, 'ID game dan nama turnamen wajib diisi', null, 400);
        }
        $ok = $this->service->update($id, $data);
        if (!$ok) {
            Response::json(false, 'Data pengaturan turnamen tidak ditemukan', null, 404);
        }
        Response::json(true, 'Pengaturan turnamen berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $ok = $this->service->delete($id);
        if (!$ok) {
            Response::json(false, 'Data pengaturan turnamen tidak ditemukan', null, 404);
        }
        Response::json(true, 'Pengaturan turnamen berhasil dihapus');
    }
}
