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

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['nama_game']) || empty($data['singkatan']) || empty($data['ukuran_tim_inti'])) {
            Response::json(false, 'Nama game, singkatan, dan ukuran tim inti wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Cabang game berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'Cabang game berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $this->service->delete($id);
        Response::json(true, 'Cabang game berhasil dihapus');
    }
}
