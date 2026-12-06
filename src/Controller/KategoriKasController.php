<?php
namespace App\Controller;

use App\Core\Auth;
use App\Core\Response;
use App\Service\KategoriKasService;

class KategoriKasController {
    private KategoriKasService $service;

    public function __construct() {
        $this->service = new KategoriKasService();
    }

    public function index(): void {
        Auth::requireKasAccess();
        Response::json(true, 'Data kategori kas berhasil dimuat', $this->service->getAll());
    }

    public function store(): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($data['nama_kategori']) || empty($data['jenis'])) {
            Response::json(false, 'Nama kategori dan jenis (MASUK/KELUAR) wajib diisi', null, 400);
        }
        $id = $this->service->create($data);
        Response::json(true, 'Kategori kas berhasil ditambahkan', ['id' => $id], 201);
    }

    public function update(int $id): void {
        Auth::requireKasAccess();
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $this->service->update($id, $data);
        Response::json(true, 'Kategori kas berhasil diperbarui', ['id' => $id]);
    }

    public function destroy(int $id): void {
        Auth::requireKasAccess();
        $this->service->delete($id);
        Response::json(true, 'Kategori kas berhasil dihapus');
    }
}