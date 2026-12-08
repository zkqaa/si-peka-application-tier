<?php
namespace App\Controller;

use App\Core\Auth;
use App\Core\Response;
use App\Service\KasTransaksiService;

class KasTransaksiController {
    private KasTransaksiService $service;

    public function __construct() {
        $this->service = new KasTransaksiService();
    }

    public function index(): void {
        Auth::requireKasAccess();
        Response::json(true, 'Data transaksi kas berhasil dimuat', $this->service->getAll());
    }

    public function store(): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['no_transaksi']) || empty($data['tanggal']) || empty($data['id_kategori_kas']) || empty($data['id_metode_pembayaran'])) {
            Response::json(false, 'Nomor transaksi, tanggal, kategori kas, dan metode pembayaran wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Transaksi kas berhasil dicatat', ['id' => $id], 201);
    }

    public function update(int $id): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'Transaksi kas berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        Auth::requireKasAccess();
        $this->service->delete($id);
        Response::json(true, 'Transaksi kas berhasil dihapus');
    }
}