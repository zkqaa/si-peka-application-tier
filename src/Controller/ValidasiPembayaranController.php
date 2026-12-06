<?php
namespace App\Controller;

use App\Core\Auth;
use App\Core\Response;
use App\Service\ValidasiPembayaranService;

class ValidasiPembayaranController {
    private ValidasiPembayaranService $service;

    public function __construct() {
        $this->service = new ValidasiPembayaranService();
    }

    public function index(): void {
        Auth::requireKasAccess();
        Response::json(true, 'Data validasi pembayaran berhasil dimuat', $this->service->getAll());
    }

    public function store(): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['no_pembayaran']) || empty($data['id_tim']) || empty($data['nominal'])) {
            Response::json(false, 'Nomor pembayaran, ID tim, dan nominal wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Data pembayaran berhasil dicatat', ['id' => $id], 201);
    }

    public function update(int $id): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $status = $data['status_validasi'] ?? 'TERVALIDASI';
        $validator = (int) ($data['id_user_validator'] ?? 1);
        $ok = $this->service->verifikasi($id, $status, $validator);
        if (!$ok) {
            Response::json(false, 'Data validasi pembayaran tidak ditemukan', null, 404);
        }
        Response::json(true, "Status pembayaran diperbarui menjadi {$status}", ['id' => $id]);
    }

    public function destroy(int $id): void {
        Auth::requireKasAccess();
        $this->service->delete($id);
        Response::json(true, 'Data validasi pembayaran berhasil dihapus');
    }
}