<?php
namespace App\Controller;

use App\Core\Auth;
use App\Core\Response;
use App\Service\MetodePembayaranService;

class MetodePembayaranController {
    private MetodePembayaranService $service;

    public function __construct() {
        $this->service = new MetodePembayaranService();
    }

    public function index(): void {
        Auth::requireKasAccess();
        Response::json(true, 'Data metode pembayaran berhasil dimuat', $this->service->getAll());
    }

    public function store(): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['keterangan'])) {
            Response::json(false, 'Keterangan metode pembayaran wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Metode pembayaran berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'Metode pembayaran berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        Auth::requireKasAccess();
        $this->service->delete($id);
        Response::json(true, 'Metode pembayaran berhasil dihapus');
    }
}