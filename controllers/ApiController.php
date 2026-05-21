<?php

class ApiController {

    private ApiModel $model;
    private string $method;
    private array $body;

    public function __construct($resource, $id = null, $sub = null) {
        $this->model  = new ApiModel();
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->body   = $this->parseBody();

        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');

        if ($this->method === 'OPTIONS') {
            http_response_code(204);
            exit();
        }

        switch ($resource) {
            case 'auth':        $this->handleAuth($id);                 break;
            case 'categorii':   $this->handleCategorii($id);            break;
            case 'lectii':      $this->handleLectii($id);               break;
            case 'teste':       $this->handleTeste($id, $sub);          break;
            case 'clasament':   $this->handleClasament();               break;
            case 'profil':      $this->handleProfil($id);               break;
            case 'gradina':     $this->handleGradina();                 break;
            case 'admin-panel': $this->handleAdminPanel($id, $sub);     break;
            default:          $this->respond(404, null, 'Resursa nu există');
        }

        exit();
    }

    // ── Utilitare ────────────────────────────────────────────────────────────

    private function parseBody(): array {
        $raw = file_get_contents('php://input');
        if (!empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) return $decoded;
        }
        return $_POST ?: [];
    }

    private function respond(int $status, $data = null, string $error = null): void {
        http_response_code($status);
        if ($error !== null) {
            echo json_encode(['success' => false, 'eroare' => $error], JSON_UNESCAPED_UNICODE);
        } else {
            $payload = ['success' => true];
            if ($data !== null) $payload['data'] = $data;
            echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        }
    }

    private function only(string ...$methods): bool {
        if (!in_array($this->method, $methods)) {
            $this->respond(405, null, 'Metodă nepermisă. Permise: ' . implode(', ', $methods));
            exit();
        }
        return true;
    }

    private function requireAuth(): int {
        if (empty($_SESSION['user_id'])) {
            $this->respond(401, null, 'Trebuie să fii autentificat');
            exit();
        }
        return (int)$_SESSION['user_id'];
    }

    private function requireAdmin(): int {
        $user_id = $this->requireAuth();
        $userModel = new UserModel();
        if (!$userModel->verifyIfAdmin()) {
            $this->respond(403, null, 'Acces interzis — necesită drepturi de administrator');
            exit();
        }
        return $user_id;
    }

    private function field(string $key): string {
        return trim($this->body[$key] ?? '');
    }

    // ── Auth ─────────────────────────────────────────────────────────────────
    //  POST /api/auth/login
    //  POST /api/auth/register
    //  POST /api/auth/logout

    private function handleAuth($action): void {
        $this->only('POST');

        switch ($action) {
            case 'login':    $this->login();    break;
            case 'register': $this->register(); break;
            case 'logout':   $this->logout();   break;
            default:         $this->respond(404, null, 'Acțiunea nu există');
        }
    }

    private function login(): void {
        $username = $this->field('username');
        $parola   = $this->body['parola'] ?? '';

        if ($username === '' || $parola === '') {
            $this->respond(400, null, 'Câmpurile username și parola sunt obligatorii');
            return;
        }

        $authModel = new AuthModel();
        $user = $authModel->getUser($username);

        if (!$user || $parola !== $user['parola']) {
            $this->respond(401, null, 'Credențiale invalide');
            return;
        }

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        $this->respond(200, [
            'id'       => $user['id'],
            'username' => $user['username'],
            'email'    => $user['email']
        ]);
    }

    private function register(): void {
        $username = $this->field('username');
        $email    = $this->field('email');
        $parola   = $this->body['parola'] ?? '';

        if ($username === '' || $email === '' || $parola === '') {
            $this->respond(400, null, 'Câmpurile username, email și parola sunt obligatorii');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->respond(422, null, 'Adresa de email este invalidă');
            return;
        }

        if (strlen($parola) < 6) {
            $this->respond(422, null, 'Parola trebuie să aibă minim 6 caractere');
            return;
        }

        $authModel = new AuthModel();

        if ($authModel->checkUsername($username)) {
            $this->respond(409, null, 'Username-ul este deja folosit');
            return;
        }

        if ($authModel->checkEmail($email)) {
            $this->respond(409, null, 'Adresa de email este deja folosită');
            return;
        }

        $id = $authModel->createUser($username, $parola, $email);

        $_SESSION['user_id']  = $id;
        $_SESSION['username'] = $username;

        $this->respond(201, ['id' => $id, 'username' => $username, 'email' => $email]);
    }

    private function logout(): void {
        session_destroy();
        $this->respond(200, ['mesaj' => 'Deconectat cu succes']);
    }

    // ── Categorii ────────────────────────────────────────────────────────────
    //  GET /api/categorii
    //  GET /api/categorii/{slug}

    private function handleCategorii($slug): void {
        $this->only('GET');

        if ($slug) {
            $categorie = $this->model->getCategorie($slug);
            if (!$categorie) {
                $this->respond(404, null, 'Categoria nu a fost găsită');
                return;
            }
            $categorie['lectii'] = $this->model->getLectiiCategorie($slug);
            $this->respond(200, $categorie);
        } else {
            $this->respond(200, $this->model->getCategorii());
        }
    }

    // ── Lectii ───────────────────────────────────────────────────────────────
    //  GET /api/lectii               ?categorie= &dificultate=
    //  GET /api/lectii/{slug}

    private function handleLectii($slug): void {
        $this->only('GET');

        if ($slug) {
            $lectie = $this->model->getLectie($slug);
            if (!$lectie) {
                $this->respond(404, null, 'Lecția nu a fost găsită');
                return;
            }
            $this->respond(200, $lectie);
        } else {
            $filtru = [
                'categorie'  => $_GET['categorie']  ?? null,
                'dificultate' => $_GET['dificultate'] ?? null
            ];
            $lectii = $this->model->getLectii($filtru);
            $this->respond(200, ['total' => count($lectii), 'lectii' => $lectii]);
        }
    }

    // ── Teste ────────────────────────────────────────────────────────────────
    //  GET  /api/teste/{id}
    //  POST /api/teste/{id}/raspunsuri   (autentificat)

    private function handleTeste($id, $sub): void {
        if (!$id || !ctype_digit((string)$id)) {
            $this->respond(400, null, 'ID-ul testului lipsește sau este invalid');
            return;
        }
        $id = (int)$id;

        if ($sub === 'raspunsuri') {
            $this->only('POST');
            $user_id = $this->requireAuth();
            $this->submitTest($id, $user_id);
        } else {
            $this->only('GET');
            $test = $this->model->getTest($id);
            if (!$test) {
                $this->respond(404, null, 'Testul nu a fost găsit');
                return;
            }
            $this->respond(200, $test);
        }
    }

    private function submitTest(int $test_id, int $user_id): void {
        $test = $this->model->getTest($test_id);
        if (!$test) {
            $this->respond(404, null, 'Testul nu a fost găsit');
            return;
        }

        $raspunsuri = $this->body['raspunsuri'] ?? null;
        if (!is_array($raspunsuri)) {
            $this->respond(400, null, 'Câmpul raspunsuri este obligatoriu și trebuie să fie un array');
            return;
        }

        $rezultat = $this->model->submitTest($test_id, $user_id, $raspunsuri);
        $this->respond(200, $rezultat);
    }

    // ── Clasament ────────────────────────────────────────────────────────────
    //  GET /api/clasament    ?limit=10

    private function handleClasament(): void {
        $this->only('GET');
        $limit = min((int)($_GET['limit'] ?? 10), 50);
        $this->respond(200, $this->model->getClasament($limit));
    }

    // ── Profil ───────────────────────────────────────────────────────────────
    //  GET /api/profil              (autentificat)
    //  PUT /api/profil              body: {username, email}
    //  PUT /api/profil/parola       body: {parola_veche, parola_noua}

    private function handleProfil($sub): void {
        $user_id = $this->requireAuth();

        if ($this->method === 'GET') {
            $this->respond(200, $this->model->getProfil($user_id));

        } elseif ($this->method === 'PUT') {
            if ($sub === 'parola') {
                $this->updateParola($user_id);
            } else {
                $this->updateProfil($user_id);
            }
        } else {
            $this->respond(405, null, 'Metodă nepermisă. Permise: GET, PUT');
        }
    }

    private function updateProfil(int $user_id): void {
        $username = $this->field('username');
        $email    = $this->field('email');

        if ($username === '' || $email === '') {
            $this->respond(400, null, 'Câmpurile username și email sunt obligatorii');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->respond(422, null, 'Adresa de email este invalidă');
            return;
        }

        $profilModel = new ProfilModel();

        if ($profilModel->checkUsername($username, $user_id)) {
            $this->respond(409, null, 'Username-ul este deja folosit');
            return;
        }

        $profilModel->updateUser($username, $email, $user_id);
        $_SESSION['username'] = $username;

        $this->respond(200, $this->model->getProfil($user_id));
    }

    private function updateParola(int $user_id): void {
        $parola_veche = $this->body['parola_veche'] ?? '';
        $parola_noua  = $this->body['parola_noua']  ?? '';

        if ($parola_veche === '' || $parola_noua === '') {
            $this->respond(400, null, 'Câmpurile parola_veche și parola_noua sunt obligatorii');
            return;
        }

        if (strlen($parola_noua) < 6) {
            $this->respond(422, null, 'Parola nouă trebuie să aibă minim 6 caractere');
            return;
        }

        $profilModel = new ProfilModel();
        $user = $profilModel->getNormalUser($user_id) ?: $profilModel->getAdmin($user_id);

        if (!$user || $parola_veche !== $user['parola']) {
            $this->respond(401, null, 'Parola veche este incorectă');
            return;
        }

        $profilModel->updateParola($parola_noua, $user_id);
        $this->respond(200, ['mesaj' => 'Parola a fost actualizată cu succes']);
    }

    // ── Gradina ──────────────────────────────────────────────────────────────
    //  GET /api/gradina    (autentificat)

    private function handleGradina(): void {
        $this->only('GET');
        $user_id = $this->requireAuth();
        $this->respond(200, $this->model->getGradina($user_id));
    }

    private function handleAdminPanel($action, $sub=null){
        $path = $action;


        if ($sub !== null) {
            $path .= '/' . $sub;
        }

        if ($this->method === 'GET'){
            
            switch ($path) {
                case 'me':
                    new AdminPanelController('getAdminData');
                    break;
                case 'lessons':
                    new AdminPanelController('getLessons');
                    break;
                case 'drafts':
                    new AdminPanelController('getDrafts');
                    break;
                case 'users':
                    new AdminPanelController('getNormalUsers');
                    break;
                case 'users/banned':
                    new AdminPanelController('getBannedUsers');
                    break;
                case 'admins':
                    new AdminPanelController('getInferiorAdmins');
                    break;
                default:
                    $this->respond(404, null, 'Actiune GET admin inexistenta');
                }
            }
        
        elseif  ($this->method === 'PATCH'){
            $_POST = $this->body;
            
            switch ($path) {
                
                case 'admins/rank':
                    new AdminPanelController('updateRank');
                    break;
                case 'admins/remove':
                    new AdminPanelController('removeAdmin');
                    break;
                case 'users/ban':
                    new AdminPanelController('banUser');
                    break;
                case 'users/unban':
                    new AdminPanelController('unbanUser');
                    break;

                default:
                    $this->respond(404, null, 'Actiune PATCH admin inexistenta');
                }
            }
            elseif ($this->method === 'DELETE'){
                $_POST = $this->body;
                switch ($path) {
                    case 'lessons':
                        new AdminPanelController('deleteLesson');
                        break;

                    default:
                    $this->respond(404, null, 'Actiune DELETE admin inexistenta');
                }
            }
            $this->respond(405, null, 'Metoda nepermisa');
    }
    
}
