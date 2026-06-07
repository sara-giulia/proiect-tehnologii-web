<?php

require_once __DIR__ . '/Controller.php';

class LectieController extends Controller {

    public function __construct($action = 'renderPage', $slug = null) {
        parent::__construct();

        if ($action === 'getJson') {
            $this->getJson($slug ?? ($_GET['slug'] ?? null));
            return;
        }

        if(!isset($_GET['id'])) {
            header("Location: " . app_url('/'));
            exit();
        }

        $id = (int) $_GET['id'];
        $this->renderPage($id);

    }

    private function renderPage($id) {
        $lectie = $this->model->getLectie($id);

        if(!$lectie) {
            header("Location: " . app_url('/'));
            exit();
        }

        $campuri = $this->model->getCampuri($id);
        $auth    = getAuthUser();
        $user_id = $auth->user_id ?? null;
        $test    = $this->model->getTest($id);
        $attempt = null;
        $userModel = new UserModel();
        $punctaj_final = $this->model->getFinalScore($id, $user_id);
        if ($test && $user_id) {
            $attempt = $this->model->getTestAttempt($test['id'], $user_id);
        }


        if($user_id && $test && $userModel->hasActiveAttempt($user_id, $id)) {
            header("Location: " . app_url('/test/' . $test['id']));
            exit();
        }

        $this->view->render($lectie,
                            $auth->username ?? null, 
                            $user_id, $campuri, 
                            $test, 
                            $attempt, 
                            $punctaj_final);
        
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
        $campuri = $this->model->getCampuri($lectie['id']);
        $test    = $this->model->getTest($lectie['id']);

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
                'continut'     => $c['tip'] == 4 ? json_decode($c['continut'], true) : ($c['continut'] ?? ''),
                'imagine'      => $c['imagine'] ?? '',
                'sfat_practic' => $c['sfat_practic'] ?? '',
            ], $campuri),
        ];

        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit();
    }
}
