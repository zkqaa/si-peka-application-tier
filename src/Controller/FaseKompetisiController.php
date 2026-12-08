<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\FaseKompetisiService;

class FaseKompetisiController {
    private FaseKompetisiService $service;
    private const VALID_TIPE = ['LIGA', 'KNOCKOUT'];
    private const VALID_STATUS = ['BELUM_MULAI', 'BERLANGSUNG', 'SELESAI'];

    public function __construct() {
        $this->service = new FaseKompetisiService();
    }

    public function index(): void {
        Response::json(true, 'Data fase kompetisi berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data fase kompetisi tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail fase kompetisi berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->validatePayload($data);
        $id = $this->service->create($data);
        Response::json(true, 'Fase kompetisi berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->validatePayload($data);
        $ok = $this->service->update($id, $data);
        if (!$ok) {
            Response::json(false, 'Data fase kompetisi tidak ditemukan', null, 404);
        }
        Response::json(true, 'Fase kompetisi berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $ok = $this->service->delete($id);
        if (!$ok) {
            Response::json(false, 'Data fase kompetisi tidak ditemukan', null, 404);
        }
        Response::json(true, 'Fase kompetisi berhasil dihapus');
    }

    private function validatePayload(array $data): void {
        if (empty($data['id_turnamen']) || empty(trim($data['nama_fase'] ?? '')) || empty($data['tipe_fase'])) {
            Response::json(false, 'ID turnamen, nama fase, dan tipe fase wajib diisi', null, 400);
        }
        $tipe = strtoupper($data['tipe_fase']);
        if (!in_array($tipe, self::VALID_TIPE, true)) {
            Response::json(false, 'Tipe fase harus LIGA atau KNOCKOUT', null, 400);
        }
        $status = strtoupper($data['status'] ?? 'BELUM_MULAI');
        if (!in_array($status, self::VALID_STATUS, true)) {
            Response::json(false, 'Status fase harus BELUM_MULAI, BERLANGSUNG, atau SELESAI', null, 400);
        }
    }
}
