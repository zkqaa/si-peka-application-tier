<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\TimService;

class TimController {
    private TimService $service;

    public function __construct() {
        $this->service = new TimService();
    }

    public function index(): void {
        Response::json(true, 'Data tim berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data tim tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail tim berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $idGame = $data['id_cabang'] ?? $data['id_game'] ?? null;
        $tag = trim($data['tag'] ?? $data['singkatan_tim'] ?? '');
        $kapten = trim($data['nama_kapten'] ?? $data['kapten'] ?? '');
        if (empty($idGame) || empty(trim($data['nama_tim'] ?? '')) || $tag === '' || $kapten === '' || empty(trim($data['kontak'] ?? ''))) {
            Response::json(false, 'Cabang game, nama tim, tag, kapten, dan kontak wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Tim berhasil ditambahkan', ['id' => $id, 'id_tim' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $idGame = $data['id_cabang'] ?? $data['id_game'] ?? null;
        $tag = trim($data['tag'] ?? $data['singkatan_tim'] ?? '');
        $kapten = trim($data['nama_kapten'] ?? $data['kapten'] ?? '');
        if (empty($idGame) || empty(trim($data['nama_tim'] ?? '')) || $tag === '' || $kapten === '' || empty(trim($data['kontak'] ?? ''))) {
            Response::json(false, 'Cabang game, nama tim, tag, kapten, dan kontak wajib diisi', null, 400);
        }
        if (!$this->service->update($id, $data)) {
            Response::json(false, 'Data tim tidak ditemukan', null, 404);
        }
        Response::json(true, 'Tim berhasil diperbarui', ['id' => $id, 'id_tim' => $id]);
    }

    public function destroy(int $id): void {
        if (!$this->service->delete($id)) {
            Response::json(false, 'Data tim tidak ditemukan', null, 404);
        }
        Response::json(true, 'Tim berhasil dihapus');
    }
}
