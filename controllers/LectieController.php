<?php

require_once __DIR__ . '/Controller.php';

class LectieController extends Controller {

    // Default: renderPage (HTML). Cand vine din API trecem action='getJson' + slug.
    public function __construct($action = 'renderPage', $slug = null) {
        parent::__construct(); // instantiaza LectieModel + LectieView

        // Ramura API: raspunde JSON pe baza slug-ului
        if ($action === 'getJson') {
            $this->getJson($slug ?? ($_GET['slug'] ?? null));
            return;
        }

        // Pagina HTML are nevoie de ?id=... in URL
        if(!isset($_GET['id'])) {
            header("Location: " . app_url('/'));
            exit();
        }

        $id = (int) $_GET['id'];
        $this->renderPage($id);

    }

    private function renderPage($id) {
        // getLectie filtreaza pe status='publicata' -> draft-urile nu apar prin ruta normala
        $lectie = $this->model->getLectie($id);

        if(!$lectie) {
            header("Location: " . app_url('/'));
            exit();
        }

        $auth    = getAuthUser();
        $user_id = $auth->user_id ?? null;
        $test    = $this->model->getTest($id);

        // Redirect ANTE query-urile costisitoare: daca are attempt IN_PROGRES, nu mai are rost sa incarcam campuri/scor
        if ($user_id && $test && (new UserModel())->hasActiveAttempt($user_id, $id)) {
            header("Location: " . app_url('/test/' . $test['id']));
            exit();
        }

        $campuri        = $this->model->getCampuri($id);
        $attempt        = ($test && $user_id) ? $this->model->getTestAttempt($test['id'], $user_id) : null;
        $punctaj_final  = $user_id ? $this->model->getFinalScore($id, $user_id) : null;
        $total_attempts = $attempt ? (new TestModel())->totalAttemptCount((int)$attempt['id'], $user_id) : 0;

        $this->view->render($lectie,
                            $auth->username ?? null,
                            $user_id, $campuri,
                            $test,
                            $attempt,
                            $punctaj_final,
                            $total_attempts);

    }

    private function getJson(?string $slug): void {
        if (!$slug) {
            http_response_code(400);
            echo json_encode(['success' => false, 'eroare' => 'Slug lipsă'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $lectie = $this->model->getLectieBySlug($slug);
        if (!$lectie) {
            http_response_code(404);
            echo json_encode(['success' => false, 'eroare' => 'Lecția nu a fost găsită'], JSON_UNESCAPED_UNICODE);
            exit();
        }
        $campuri = $this->model->getCampuri((int)$lectie['id']);
        $test    = $this->model->getTest((int)$lectie['id']);

        // Pe API expunem doar attempt-ul FINALIZAT (pt link la rezultat); cel in progres nu intereseaza clientul
        $attempt_result_id = null;
        $auth = getAuthUser();
        if ($test && $auth && $auth->user_id) {
            $testModel = new TestModel();
            $attempt_result_id = $testModel->getCompletedAttemptId((int)$test['id'], (int)$auth->user_id);
        }

        $data = [
            'id'                => (int)$lectie['id'],
            'titlu'             => $lectie['titlu'],
            'categorie'         => $lectie['categorie'],
            'slug_categorie'    => $lectie['slug_categorie'],
            'dificultate'       => $lectie['dificultate'],
            'descriere'         => $lectie['descriere'],
            'moment_propice'    => $lectie['moment_propice'] ?? '',
            'test_id'           => $test ? (int)$test['id'] : null,
            'attempt_result_id' => $attempt_result_id,
            'campuri'        => array_map(fn($c) => [
                'id'           => (int)$c['id'],
                'tip'          => (int)$c['tip'],
                // tip == 4 = quiz/chestionar -> continut e JSON serializat in BD, il decodam pt client (?? [] daca e corupt)
                'continut'     => $c['tip'] == 4 ? (json_decode($c['continut'] ?? '{}', true) ?? []) : ($c['continut'] ?? ''),
                'imagine'      => $c['imagine'] ?? '',
                'sfat_practic' => $c['sfat_practic'] ?? '',
            ], $campuri),
        ];

        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit();
    }
}
