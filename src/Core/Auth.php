<?php
namespace App\Core;

class Auth {
    public static function requireKasAccess(): void {
        $aksesKas = $_SERVER['HTTP_X_AKSES_KAS'] ?? '0';
        if ($aksesKas !== '1' && strtolower($aksesKas) !== 'true') {
            Response::json(false, 'Akses ditolak: Modul Kas khusus Panitia/Bendahara (akses_kas = FALSE)', null, 403);
        }
    }
}