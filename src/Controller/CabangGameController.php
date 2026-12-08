<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\CabangGameService;

class CabangGameController {
    private CabangGameService $service;

    public function __construct() {
        $this->service = new CabangGameService();
    }

    public function index(): void {
        Response::json(true, 'Data cabang game berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data cabang game tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail cabang game berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty(trim($data['nama_game'] ?? '')) || empty(trim($data['singkatan'] ?? '')) || empty($data['ukuran_tim_inti'])) {
            Response::json(false, 'Nama game, singkatan, dan ukuran tim inti wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Cabang game berhasil ditambahkan', ['id' => $id, 'id_cabang' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty(trim($data['nama_game'] ?? '')) || empty(trim($data['singkatan'] ?? '')) || empty($data['ukuran_tim_inti'])) {
            Response::json(false, 'Nama game, singkatan, dan ukuran tim inti wajib diisi', null, 400);
        }
        if (!$this->service->update($id, $data)) {
            Response::json(false, 'Data cabang game tidak ditemukan', null, 404);
        }
        Response::json(true, 'Cabang game berhasil diperbarui', ['id' => $id, 'id_cabang' => $id]);
    }

    public function destroy(int $id): void {
        if (!$this->service->delete($id)) {
            Response::json(false, 'Data cabang game tidak ditemukan', null, 404);
        }
        Response::json(true, 'Cabang game berhasil dihapus');
    }
}
