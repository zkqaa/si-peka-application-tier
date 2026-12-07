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

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_game']) || empty($data['nama_tim']) || empty($data['singkatan_tim']) || empty($data['kapten']) || empty($data['kontak'])) {
            Response::json(false, 'Cabang game, nama tim, singkatan tim, kapten, dan kontak wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Tim berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'Tim berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $this->service->delete($id);
        Response::json(true, 'Tim berhasil dihapus');
    }
}
