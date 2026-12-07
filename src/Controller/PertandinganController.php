<?php
namespace App\Controller;

use App\Core\Response;
use App\Service\PertandinganService;

class PertandinganController {
    private PertandinganService $service;
    private const VALID_STATUS = ['TERJADWAL', 'LIVE', 'SELESAI'];

    public function __construct() {
        $this->service = new PertandinganService();
    }

    public function index(): void {
        Response::json(true, 'Data pertandingan berhasil dimuat', $this->service->getAll());
    }

    public function show(int $id): void {
        $row = $this->service->getById($id);
        if (!$row) {
            Response::json(false, 'Data pertandingan tidak ditemukan', null, 404);
        }
        Response::json(true, 'Detail pertandingan berhasil dimuat', $row);
    }

    public function store(): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->validatePayload($data);
        $id = $this->service->create($data);
        Response::json(true, 'Pertandingan berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->validatePayload($data);
        $ok = $this->service->update($id, $data);
        if (!$ok) {
            Response::json(false, 'Data pertandingan tidak ditemukan', null, 404);
        }
        Response::json(true, 'Pertandingan berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        $ok = $this->service->delete($id);
        if (!$ok) {
            Response::json(false, 'Data pertandingan tidak ditemukan', null, 404);
        }
        Response::json(true, 'Pertandingan berhasil dihapus');
    }

    private function validatePayload(array $data): void {
        if (
            empty($data['id_fase']) ||
            empty(trim($data['kode_match'] ?? '')) ||
            empty(trim($data['babak'] ?? '')) ||
            empty($data['tanggal']) ||
            empty($data['waktu']) ||
            empty($data['id_tim_a']) ||
            empty($data['id_tim_b'])
        ) {
            Response::json(false, 'ID fase, kode match, babak, tanggal, waktu, dan kedua tim wajib diisi', null, 400);
        }
        if ((int) $data['id_tim_a'] === (int) $data['id_tim_b']) {
            Response::json(false, 'Tim A dan Tim B tidak boleh sama', null, 400);
        }
        $status = strtoupper($data['status_match'] ?? 'TERJADWAL');
        if (!in_array($status, self::VALID_STATUS, true)) {
            Response::json(false, 'Status match harus TERJADWAL, LIVE, atau SELESAI', null, 400);
        }
    }
}
