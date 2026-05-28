<?php

function clearAuthCookie(){
    setcookie('gat_token', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
}

/*
    Functie care returneaza informatiile despre utilizatorul logat pe baza tokenului JWT din cookie 
    sau header. Daca tokenul e invalid returneaza null. In cazul utilizatorilor banati, va returna 
    null si va redirectiona catre pagina de banned sau va returna un raspuns JSON cu codul de eroare 
    ACCOUNT_BANNED daca e o cerere catre API, care la randul ei va redirectiona utilizator catre pagina
    banned, stergand si cookie-ul de autentificare in ambele cazuri. 
*/

function getAuthUser(): ?object {
    $tokens = [];
    $apiPath = '/Proiect-Tehnologii-Web/api/';
    $banPagePath = '/Proiect-Tehnologii-Web/banned';
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);

    if (!empty($_COOKIE['gat_token'])) {
        $tokens[] = $_COOKIE['gat_token'];
    }

    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!empty($authHeader) && str_starts_with($authHeader, 'Bearer ')) {
        $tokens[] = substr($authHeader, 7);
    }

    foreach ($tokens as $token) {
        try {
            $auth = JwtHelper::verifyToken($token);

            $userModel = new UserModel();

            if ($userModel->isBanned($auth->user_id)) {
                clearAuthCookie();

                if (str_starts_with($currentPath, $apiPath)) {
                    http_response_code(403);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'code' => 'ACCOUNT_BANNED',
                        'redirect' => '/Proiect-Tehnologii-Web/banned'
                    ]);
                    exit();
                }

                if (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) !== $banPagePath) {
                    header('Location: /Proiect-Tehnologii-Web/banned');
                    exit();
                }

                return null;
            }

            return $auth;
        } catch (\Throwable $e) {}
    }

    return null;
}