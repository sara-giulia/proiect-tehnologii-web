<?php

function getAuthUser(): ?object {
    // Incearca cookie-ul (web)
    $tokens = [];
    if (!empty($_COOKIE['gat_token'])) {
        $tokens[] = $_COOKIE['gat_token'];
    }
    // Incearca Bearer header (API)
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!empty($authHeader) && str_starts_with($authHeader, 'Bearer ')) {
        $tokens[] = substr($authHeader, 7);
    }

    //Verifica ca utilizatorul sa nu fie banat, altfel ii va expira tokenul si va fi deconectat

    foreach ($tokens as $token) {
        try {
            $auth = JwtHelper::verifyToken($token);
            $userModel = new UserModel();
            if ($userModel->isBanned($auth->user_id)) {
                setcookie('gat_token', '', [
                    'expires' => time() - 3600,
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Strict'
                ]);

                return null;
            }

            return $auth;
        } catch (\Throwable $e) {}
    }

    return null;
}
