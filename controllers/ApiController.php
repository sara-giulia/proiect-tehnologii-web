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
        // CORS deschis (*) - clientii externi pot consuma API-ul. Cookie-ul gat_token e SameSite=Strict deci nu se expune oricum.
        // NOTA: lipseste 'Authorization' din Allow-Headers - clientii cross-origin care folosesc Bearer nu pot trimite tokenul!
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');

        if ($this->method === 'OPTIONS') {
            http_response_code(204);
            exit();
        }

        switch ($resource) {
            case 'auth':            $this->handleAuth($id);                 break;
            case 'categorii':       $this->handleCategorii($id);            break;
            case 'lectii':          $this->handleLectii($id);               break;
            case 'test':            $this->handleTests($id, $sub);          break;
            case 'test-attempt':    $this->handleTestAttempts($id, $sub);   break;
            case 'create-test' :    $this->handleCreateTest($id, $sub);     break;
            case 'clasament':       $this->handleClasament($id);            break;
            case 'profil':          $this->handleProfil($id);               break;
            case 'gradina':         $this->handleGradina();                 break;
            case 'categorie':       $this->handleCategoriePage($id);        break;
            case 'lectie':          $this->handleLectiePage($id);           break;
            case 'create-lesson':   $this->handleCreateLesson($id, $sub);   break;
            case 'admin-panel':     $this->handleAdminPanel($id, $sub);     break;
            case 'comentarii':      $this->handleComentarii($id);           break;
            case 'rss':             $this->handleRss($id, $sub);            break;
            default:                $this->respond(404, null, 'Resursa nu există');
        }

        exit();
    }

    // ── Utilitare ────────────────────────────────────────────────────────────

    // Citeste body-ul: incearca JSON pe php://input intai, apoi cade pe $_POST pentru form-urilor multipart/x-www-form-urlencoded
    private function parseBody(): array {
        $raw = file_get_contents('php://input');
        if (!empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) return $decoded;
        }
        return $_POST ?: [];
    }

    private function respond(int $status, $data = null, ?string $error = null): void {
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
        // Bearer header (API clients / mobile)
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if ($authHeader !== '' && str_starts_with($authHeader, 'Bearer ')) {
            $token = substr($authHeader, 7);
            try {
                $payload = JwtHelper::verifyToken($token);
                $userModel = new UserModel();

                    if ($userModel->isBanned($payload->user_id)) {
                        $this->respond(403, [
                            'success' => false,
                            'code' => 'ACCOUNT_BANNED',
                            'redirect' => app_url('/banned')
                        ], 'Cont banat');
                        exit();
                    }
                return (int)$payload->user_id;
            } catch (\Throwable $e) {
                $this->respond(401, null, 'Token JWT invalid sau expirat');
                exit();
            }
        }

        // httpOnly cookie (browser AJAX)
        $auth = getAuthUser();
        if ($auth && $auth->user_id) {
            return (int)$auth->user_id;
        }

        $this->respond(401, null, 'Trebuie să fii autentificat');
        exit();
    }

    // Functie helper pentru a limita anumite servicii doar administratorilor
    private function requireAdmin(): int {
        $user_id = $this->requireAuth();
        $userModel = new UserModel();
        if (!$userModel->isAdministrator($user_id)) {
            $this->respond(403, null, 'Acces interzis - necesită drepturi de administrator');
            exit();
        }
        return $user_id;
    }

    // Functie helper pentru a limita administratorii de un rang inferior din a accesa anumite servicii
    private function requireRank($rank, $admin_id){
        $currentRank = (new AdminPanelModel())->getAdminRank($admin_id);
        if($rank > $currentRank){
            $this->respond(403, null, 'Acces interzis - necesită rang cel puțin egal cu ' . $rank);
            exit();
        }
        return $currentRank;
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

        if (!$user || !password_verify($parola, $user['parola'])) {
            $this->respond(401, null, 'Credențiale invalide');
            return;
        }

        if(($user['status_cont'] ?? 'Activ') === 'Banned'){
            $this->respond(403, null, 'Cont banat');
            return;
        }

        $token = JwtHelper::generateToken((int)$user['id'], $user['email'] ?? '', $user['username'] ?? '');

        setcookie('gat_token', $token, [
            'expires'  => time() + JwtConfig::EXPIRATION,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);

        $this->respond(200, [
            'token'      => $token,
            'user_id'    => (int)$user['id'],
            'username'   => $user['username'],
            'expires_in' => JwtConfig::EXPIRATION,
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

        $id = $authModel->createUser($username, password_hash($parola, PASSWORD_DEFAULT), $email);

        $token = JwtHelper::generateToken((int)$id, $email, $username);
        setcookie('gat_token', $token, [
            'expires'  => time() + JwtConfig::EXPIRATION,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);

        $this->respond(201, ['id' => $id, 'username' => $username, 'email' => $email]);
    }

    private function logout(): void {
        setcookie('gat_token', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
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
    //  GET  /api/test/{id}/start                       - Incepe un attempt nou si preia datele destului          
    //  GET  /api/create-test/load                      - DEPRECATED. Inainte, reincarca datele editorului de teste
    //  POST /api/create-test/preview                   - Preia date pentru preview
    //  POST /api/create-test/save                      - Salveaza testul creat
    //  POST /api/test-attempt/{attempt_id}/submit      - Face submit la un attempt
    //  GET  /api/test-attempt/{attempt_id}             - Preia datele legate de rezultatelel optinute

    private function handleTests($id, $sub){
        if(!$id || !(new TestModel())->testExistsById($id)){
            $this->respond(404, null, 'ID inexistent');
            return;
        }

        if ($this->method === 'GET' && $sub === 'start') {
            $this->requireAuth();
            new TestController('startTest', $id);
            return;
        }

    $this->respond(405, null, 'Metoda inexistenta');

    }
    private function handleCreateTest($action, $sub = null): void {
        $this->requireAdmin();
        $path = $action;

        if ($path === null) {
            $this->respond(404, null, 'Actiune inexistenta');
            return;
        }

        if ($sub !== null) {
            $path .= '/' . $sub;
        }

        if ($this->method === 'GET' && $path === 'load') {
            new CreateTestController('loadData', []);
            return;
        }

        if ($this->method === 'POST') {
            switch($path){
                case 'preview':     new CreateTestController('preview', []);    break;
                case 'save':        new CreateTestController('storeData', []);   break;
                default: 
                    break;
            }
        }

        $this->respond(405, null, 'Actiune inexistenta');
    }
    
    private function handleTestAttempts($id, $sub){
        if (!$id) {
            $this->respond(404, null, 'ID inexistent');
            return;
        }
        if($id < 0){
            $this->respond(404, null, 'ID invalid');
            return;
        }

        if ($this->method === 'POST' && $sub === 'submit') {
            $this->requireAuth();
            new TestController('submitTest', $id);
            return;
        }
        if($this->method === 'GET'){
            $this->requireAuth();
            new TestResultController($id, 'getResults');
            return;
        }

        $this->respond(405, null, 'Metoda inexistenta');
}



    // ── Clasament ────────────────────────────────────────────────────────────
    //  GET /api/clasament              ?limit=10
    //  GET /api/clasament/me           pozitia user-ului logat (cand nu e in top N)
    //  GET /api/clasament/exportJSON   exporta JSON-ul asociat clasamentului (?limit=10)
    //  GET /api/clasament/exportCSV    exporta CSV-ul asociat clasamentului (?limit=10)

    private function handleClasament($sub = null): void {
        $this->only('GET');
        switch($sub){
            case 'me':          new ClasamentController('getJsonMe');   break;
            case 'exportJSON':  new ClasamentController('exportJSON');  break;
            case 'exportCSV':   new ClasamentController('exportCSV');   break;
            default:            new ClasamentController('getJson');     break;
        }

    }

    // ── Profil ───────────────────────────────────────────────────────────────
    //  GET /api/profil              (autentificat)
    //  PUT /api/profil              body: {username, email}
    //  PUT /api/profil/parola       body: {parola_veche, parola_noua}

    private function handleProfil($sub): void {
        $user_id = $this->requireAuth();

        if ($this->method === 'GET') {
            new ProfilController('getJson');

        } elseif ($this->method === 'PUT') {
            if ($sub === 'parola') {
                $this->updateParola($user_id);
            } else {
                $this->updateProfil($user_id);
            }

        } elseif ($this->method === 'POST' && $sub === 'photo') {
            $this->updatePhoto($user_id);

        } else {
            $this->respond(405, null, 'Metodă nepermisă. Permise: GET, PUT');
        }
    }

    private function updatePhoto(int $user_id): void {
        if (!isset($_FILES['poza_profil']) || $_FILES['poza_profil']['error'] !== 0 || $_FILES['poza_profil']['size'] === 0) {
            $this->respond(400, null, 'Fișier lipsă sau invalid');
            return;
        }
        $ext = strtolower(pathinfo($_FILES['poza_profil']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $this->respond(422, null, 'Format nesuportat. Folosiți jpg, png sau webp');
            return;
        }
        $dir = DIRECTORY_SITE . SLASH . 'images' . SLASH . 'profil';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $cale = 'images/profil/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['poza_profil']['tmp_name'], DIRECTORY_SITE . SLASH . $cale);
        $profilModel = new ProfilModel();
        $profilModel->updatePoza($cale, $user_id);
        $this->respond(200, ['poza' => $cale]);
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
        $this->respond(200, ['username' => $username, 'email' => $email]);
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

        if (!$user || !password_verify($parola_veche, $user['parola'])) {
            $this->respond(401, null, 'Parola veche este incorectă');
            return;
        }

        $profilModel->updateParola(password_hash($parola_noua, PASSWORD_DEFAULT), $user_id);
        $this->respond(200, ['mesaj' => 'Parola a fost actualizată cu succes']);
    }

    // ── Gradina ──────────────────────────────────────────────────────────────
    //  GET /api/gradina    (autentificat)

    private function handleGradina(): void {
        $this->only('GET');
        $this->requireAuth();
        new GradinaController('getJson');
    }

    // ── Categorie (lista lectii) ──────────────────────────────────────────────
    //  GET /api/categorie/{slug}

    private function handleCategoriePage($slug): void {
        $this->only('GET');
        if (!$slug) { $this->respond(400, null, 'Slug lipsă'); return; }
        new ListaLectiiController('getJson', $slug);
    }

    // ── Lectie ────────────────────────────────────────────────────────────────
    //  GET /api/lectie/{slug}

    private function handleLectiePage($slug): void {
        $this->only('GET');
        if (!$slug) { $this->respond(400, null, 'Slug lipsă'); return; }
        new LectieController('getJson', $slug);
    }

    // ── Create Lesson ────────────────────────────────────────────────────────────
    //  POST /api/create-lesson/preview
    //  POST /api/create-lesson/save
    //  POST /api/create-lesson/save/{id}   (editare)

    private function handleCreateLesson($action, $sub = null): void {
        $this->requireAdmin();
        if ($action === null) {
            $this->respond(404, null, 'Actiune inexistenta');
            return;
        }
        if ($this->method === 'POST') {
            switch ($action) {
                case 'preview':
                    new CreateLessonController('preview');
                    return;
                case 'save':
                    if ($sub !== null) $_GET['id'] = (int)$sub;
                    new CreateLessonController('storeData');
                    return;
            }
        }
        $this->respond(405, null, 'Actiune inexistenta');
    }



    // ── Admin Panel ───────────────────────────────────────────────────────────
    //
    // ── NECESITA RANG >= 1 ─────────────────────────────────────────────────────
    //
    //  GET     /api/admin-panel/me              - rang-ul adminului
    //  GET     /api/admin-panel/lessons         - lectiile adminului
    //  GET     /api/admin-panel/admins          - lista de administratori ai sitelui
    //  GET     /api/admin-panel/drafts          - ciornele adminului
    //  DELETE  /api/admin-panel/lessons         - sterge o lectie (primit in body)
    //  DELETE  /api/admin-panel/tests           - sterge un test  (primit in body)
    //
    // ── NECESITA RANG >= 2 ─────────────────────────────────────────────────────
    //
    //  GET     /api/admin-panel/users           - lista utilizatorilor de pe site
    //  GET     /api/admin-panel/users/banned    - lista utilizatorilor banati
    //  GET     /api/admin-panel/lessons/other   - lectiile adminilor inferior
    //  GET     /api/admin-panel/admins/inferior - lista adminilor inferiori
    //  PATCH   /api/admin-panel/admins/rank     - actualizeaza rangul unui admin (primite in body)
    //  PATCH   /api/admin-panel/admins/remove   - elimina un admin (primit in body)
    //  PATCH   /api/admin-panel/users/ban       - baneaza utilizator (primit in body)
    //  PATCH   /api/admin-panel/users/unban     - debaneaza utilizator (primit in body)

    private function handleAdminPanel($action, $sub=null){
        $admin = $this->requireAdmin();
        $path = $action;

        if($action === null){
            $this->respond(405, null, 'Actiune inexistenta');
            return;
        }


        if ($sub !== null) {
            $path .= '/' . $sub;
        }

        if ($this->method === 'GET'){
            
            switch ($path) {
                case 'me':              new AdminPanelController('getAdminData');       break;
                case 'lessons':         new AdminPanelController('getLessons');         break;
                case 'admins':          new AdminPanelController('getAllAdmins');       break;
                case 'drafts':          new AdminPanelController('getDrafts');          break;
                case 'lessons/other':   
                    $this->requireRank(2, $admin); 
                    new AdminPanelController('getOtherLessons');    
                    break;

                case 'users':           
                    $this->requireRank(2, $admin); 
                    new AdminPanelController('getNormalUsers');     
                    break;

                case 'users/banned':    
                    $this->requireRank(2, $admin); 
                    new AdminPanelController('getBannedUsers');     
                    break;

                case 'admins/inferior': 
                    $this->requireRank(2, $admin); 
                    new AdminPanelController('getInferiorAdmins');  
                    break;
                

                default:
                    $this->respond(404, null, 'Actiune GET admin inexistenta');
                }
            }
        
        elseif  ($this->method === 'PATCH'){
            $_POST = $this->body;
            $this->requireRank(2, $admin);
            switch ($path) {
                
                case 'admins/rank':     new AdminPanelController('updateRank');     break;
                case 'admins/remove':   new AdminPanelController('removeAdmin');    break;
                case 'users/ban':       new AdminPanelController('banUser');        break;
                case 'users/unban':     new AdminPanelController('unbanUser');      break;

                default:
                    $this->respond(404, null, 'Actiune PATCH admin inexistenta');
                }
            }
            elseif ($this->method === 'DELETE'){
                $_POST = $this->body;
                switch ($path) {
                    case 'lessons':     new AdminPanelController('deleteLesson');   break;
                    case 'tests':       new AdminPanelController('deleteTest');     break;

                    default:
                    $this->respond(404, null, 'Actiune DELETE admin inexistenta');
                }
            }
            $this->respond(405, null, 'Metoda inexistenta');
    }

    // ── Comentarii ───────────────────────────────────────────────────────────
    //  GET    /api/comentarii/{id_lectie}    - lista comentarii (public)
    //  POST   /api/comentarii/{id_lectie}    - adauga comentariu (autentificat)
    //  DELETE /api/comentarii/{id_comentariu} - sterge comentariu (admin)

    private function handleComentarii($id): void {
        if ($id === null || !ctype_digit((string)$id)) {
            $this->respond(400, null, 'ID lipsa sau invalid');
            return;
        }
        $id = (int)$id;
        $model = new ComentariiModel();

        if ($this->method === 'GET') {
            $user_id = null;
            $auth = getAuthUser();
            if ($auth && $auth->user_id) $user_id = (int)$auth->user_id;
            $is_admin = $user_id !== null && (new UserModel())->isAdministrator($user_id);
            $this->respond(200, [
                'user_id'     => $user_id,
                'is_admin'    => (bool)$is_admin,
                'comentarii'  => $model->getComentarii($id),
            ]);
            return;
        }

        if ($this->method === 'POST') {
            $user_id  = $this->requireAuth();
            $continut = trim($this->body['continut'] ?? '');
            if ($continut === '') {
                $this->respond(400, null, 'Comentariul nu poate fi gol');
                return;
            }
            if (mb_strlen($continut) > 1000) {
                $this->respond(422, null, 'Comentariul este prea lung (maxim 1000 caractere)');
                return;
            }
            $new_id = $model->addComentariu($id, $user_id, $continut);
            $com    = $model->getComentariu((int)$new_id);
            $this->respond(201, $com);
            return;
        }

        if ($this->method === 'DELETE') {
            $this->requireAdmin();
            $model->deleteComentariu($id);
            $this->respond(200, ['mesaj' => 'Comentariul a fost sters']);
            return;
        }

        $this->respond(405, null, 'Metoda nepermisa');
    }

    // ── Flux RSS ───────────────────────────────────────────────────────────
    // GET /api/rss/clasament/{count}   - preia clasamentul intr-un flux rss. Numarul de utilizatori preluati se poate modifica

    private function handleRss($action, $sub = null){

        if ($action === null) {
            $this->respond(404, null, 'Actiune inexistenta');
            return;
        }

        if ($this->method === 'GET') {
            if($action=='clasament'){
                $count = 10;
                if($sub !== null){
                    if(!ctype_digit($sub) || (int)$sub < 1){
                        $this->respond(400, null, 'Numar invalid de elemente');
                        return;
                    }
                    $count = (int)$sub;
                }
                new RssController('clasament', $count);
                return;
            }
            
        }

        $this->respond(405, null, 'Metoda nepermisa');
    
}
    
}
