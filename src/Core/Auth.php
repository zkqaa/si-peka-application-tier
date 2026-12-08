<?php
namespace App\Core;

class Auth {
    private static function secret(): string {
        return $_ENV['APP_SECRET'] ?? 'sipeka-polindra-2026-secret';
    }

    public static function issueToken(array $user): string {
        $payload = json_encode([
            'id_user'   => (int) ($user['id_user'] ?? $user['id'] ?? 0),
            'username'  => $user['username'] ?? '',
            'akses_kas' => (bool) ($user['akses_kas'] ?? false),
            'exp'       => time() + 86400
        ]);
        $b64 = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $b64, self::secret());
        return $b64 . '.' . $sig;
    }

    public static function decodeBearerToken(): ?array {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if ($header === '' && function_exists('getallheaders')) {
            foreach (getallheaders() as $k => $v) {
                if (strcasecmp($k, 'Authorization') === 0) {
                    $header = $v;
                    break;
                }
            }
        }
        if (!preg_match('/Bearer\s+(.+)/i', $header, $m)) {
            return null;
        }
        $parts = explode('.', trim($m[1]), 2);
        if (count($parts) !== 2) {
            return null;
        }
        [$b64, $sig] = $parts;
        $expected = hash_hmac('sha256', $b64, self::secret());
        if (!hash_equals($expected, $sig)) {
            return null;
        }
        $padded = strtr($b64, '-_', '+/') . str_repeat('=', (4 - strlen($b64) % 4) % 4);
        $data = json_decode(base64_decode($padded), true);
        if (!is_array($data) || ($data['exp'] ?? 0) < time()) {
            return null;
        }
        return $data;
    }

    public static function requireKasAccess(): void {
        $claims = self::decodeBearerToken();
        if ($claims !== null) {
            if (!empty($claims['akses_kas'])) {
                return;
            }
            Response::json(false, 'Akses ditolak: Modul Kas khusus Panitia/Bendahara (akses_kas = FALSE)', null, 403);
        }

        $aksesKas = $_SERVER['HTTP_X_AKSES_KAS'] ?? '0';
        if ($aksesKas !== '1' && strtolower($aksesKas) !== 'true') {
            Response::json(false, 'Akses ditolak: Modul Kas khusus Panitia/Bendahara (akses_kas = FALSE)', null, 403);
        }
    }
}
