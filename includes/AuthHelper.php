<?php

// Sterge cookie-ul de autentificare setand expirarea in trecut
// Apelata la logout sau cand userul devine banat
function clearAuthCookie(){
    setcookie('gat_token', '', [
        'expires' => time() - 3600,    // 1h in trecut -> browserul il sterge instant
        'path' => '/',                  // valabil pe tot site-ul
        'httponly' => true,             // JavaScript nu il poate citi (protectie XSS)
        'samesite' => 'Strict'          // nu se trimite la cereri cross-site (protectie CSRF)
    ]);
}

function app_base_path(): string {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $basePath = rtrim(dirname($scriptName), '/');

    if($basePath === ''){
        return '';
    }
    return $basePath === '.' ? '' : $basePath;
}

function app_url(string $path = ''): string {
    return app_base_path() . '/' . ltrim($path, '/');
}

function app_absolute_url(string $path = ''): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . app_url($path);
}

/*
    Functie care returneaza informatiile despre utilizatorul logat pe baza tokenului JWT din cookie
    sau header. Daca tokenul e invalid returneaza null. In cazul utilizatorilor banati, va returna
    null si va redirectiona catre pagina de banned sau va returna un raspuns JSON cu codul de eroare
    ACCOUNT_BANNED daca e o cerere catre API, care la randul ei va redirectiona utilizator catre pagina
    banned, stergand si cookie-ul de autentificare in ambele cazuri.
*/

// Returneaza obiectul user (cu user_id, email, username) daca e logat, altfel null
// Tipul de retur ?object inseamna "object SAU null"
function getAuthUser(): ?object {
    $tokens = [];                                                          // colectam toate tokenurile gasite
    $apiPath = app_url('/api/');                                            // prefix pentru cereri API
    $banPagePath = app_url('/banned');                                      // pagina de banned (evitam redirect infinit)
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);  // path-ul curent fara query string

    // Sursa 1: cookie (folosita de browser la navigare normala)
    if (!empty($_COOKIE['gat_token'])) {
        $tokens[] = $_COOKIE['gat_token'];
    }

    // Sursa 2: header Authorization: Bearer <token> (folosita de clienti API externi)
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!empty($authHeader) && str_starts_with($authHeader, 'Bearer ')) {
        $tokens[] = substr($authHeader, 7);  // taie prefixul "Bearer " (7 caractere)
    }

    // Incercam fiecare token pana gasim unul valid
    foreach ($tokens as $token) {
        try {
            // Decodeaza tokenul si verifica signature + expirare
            // Arunca exceptie daca e invalid - prinsa de catch-ul de jos
            $auth = JwtHelper::verifyToken($token);

            // Verificam in BD daca userul a fost banat intre timp (token putea fi emis inainte de ban)
            $userModel = new UserModel();

            if ($userModel->isBanned($auth->user_id)) {
                clearAuthCookie();  // sterge cookie-ul - userul e banat

                // Daca cererea e catre API, raspundem JSON cu codul ACCOUNT_BANNED
                // Frontend-ul JS va detecta acest cod si va face redirect
                if (str_starts_with($currentPath, $apiPath)) {
                    http_response_code(403);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'code' => 'ACCOUNT_BANNED',
                        'redirect' => app_url('/banned')
                    ]);
                    exit();
                }

                // Daca e o cerere HTML normala si NU suntem deja pe /banned, redirectionam acolo
                // Verificarea evita redirect infinit (banned -> banned -> banned ...)
                if (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) !== $banPagePath) {
                    header('Location: ' . app_url('/banned'));
                    exit();
                }

                return null;  // suntem pe /banned - lasam pagina sa se randeze
            }

            return $auth;  // token valid + user nu e banat -> returnam datele userului
        } catch (\Throwable $e) {}  // token invalid/expirat - ignoram si trecem la urmatorul
    }

    return null;  // niciun token valid - userul nu e logat
}