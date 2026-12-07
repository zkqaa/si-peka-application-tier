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

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['id_tim']) || empty($data['nickname']) || empty($data['nama_lengkap']) || empty($data['role_ingame'])) {
            Response::json(false, 'Tim, nickname, nama lengkap, dan role in-game wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Pemain berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'Pemain berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $this->service->delete($id);
        Response::json(true, 'Pemain berhasil dihapus');
    }
}
