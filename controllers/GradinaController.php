<?php

require_once __DIR__ . '/Controller.php';

// Controller pentru pagina /gradina (HTML) si endpoint-ul GET /api/gradina (JSON)
// Gradina = lista de "plante" (lectii cu premiu) cu marcaj castigat/blocate pentru user-ul curent
// Folosita si de toate_lectiile.js pentru a sti ce lectii sunt finalizate (badge "Completat")
class GradinaController extends Controller {

    // Folosit doar in ramura renderPage pentru verifyIfConnected. Ramura getJson isi instantiaza local un UserModel (L31).
    private $userModel;

    public function __construct($action = 'renderPage') {
        parent::__construct();

        // Ramura API: GET /api/gradina — ApiController::handleGradina a apelat requireAuth() inainte,
        // deci $auth e garantat sa existe; ternarul de mai jos e defensiv unreachable
        if ($action === 'getJson') {
            $auth = getAuthUser();
            $this->getJson($auth ? (int)$auth->user_id : 0);
            return;
        }

        // Ramura HTML: GET /gradina — verifyIfConnected face singura header(Location:/login) + exit() daca nu e logat
        // (if/exit de mai jos e defensiv unreachable — consistent cu pattern-ul din celelalte controllere)
        $this->userModel = new UserModel();
        if(!$this->userModel->verifyIfConnected()) {
            exit();
        }

        $auth = getAuthUser();
        // Ternarul $auth ? ... e defensiv — verifyIfConnected a garantat deja ca $auth exista
        $this->view->render($auth ? $auth->username : null, $auth ? (int)$auth->user_id : 0);
    }

    // Raspuns JSON pentru GET /api/gradina — lista plantelor + numar castigate + total
    private function getJson(int $user_id): void {
        $plante = $this->model->getPlante($user_id);

        // DECIZIE DE DESIGN: admin-ii vad gradina "completa" — toate plantele marcate castigat=1
        // Motivare: admin-ul nu participa la sistemul de progres, dar isi poate previzualiza UI-ul cu starea "totul completat"
        // Daca vrei sa schimbi: scoate blocul de mai jos si admin va vedea castigat=null pe tot (la fel ca un user nou)
        $userModel = new UserModel();
        if ($user_id && $userModel->isAdministrator($user_id)) {
            foreach ($plante as &$p) { $p['castigat'] = 1; }
            unset($p); // OBLIGATORIU dupa foreach by-reference (&$p) — altfel $p ramane referinta la ultimul element si poate produce bug-uri subtile la modificari ulterioare
        }

        // Counter pentru cate plante sunt deja castigate — afisat in UI ca "X/Y plante in gradina"
        // array_filter cu fn($p) => $p['castigat'] = lasa doar randurile unde castigat e truthy (id != null)
        $castigate = count(array_filter($plante, fn($p) => $p['castigat']));
        echo json_encode(['success' => true, 'data' => [
            'plante'    => $plante,
            'castigate' => $castigate,
            'total'     => count($plante)
        ]], JSON_UNESCAPED_UNICODE);
        exit(); // OBLIGATORIU — altfel router/PHP poate emite output suplimentar dupa JSON
    }
}
