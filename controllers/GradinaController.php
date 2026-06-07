<?php

require_once __DIR__ . '/Controller.php';

class GradinaController extends Controller {

    private $userModel;

    public function __construct($action = 'renderPage') {
        parent::__construct();

        if ($action === 'getJson') {
            $auth = getAuthUser();
            $this->getJson($auth ? (int)$auth->user_id : 0);
            return;
        }

        $this->userModel = new UserModel();
        if(!$this->userModel->verifyIfConnected()) {
            exit();
        }

        $auth = getAuthUser();
        $this->view->render($auth ? $auth->username : null, $auth ? (int)$auth->user_id : 0);
    }

    private function getJson(int $user_id): void {
        $plante = $this->model->getPlante($user_id);

        $userModel = new UserModel();
        if ($user_id && $userModel->isAdministrator($user_id)) {
            foreach ($plante as &$p) { $p['castigat'] = 1; }
            unset($p);
        }

        $castigate = count(array_filter($plante, fn($p) => $p['castigat']));
        echo json_encode(['success' => true, 'data' => [
            'plante'    => $plante,
            'castigate' => $castigate,
            'total'     => count($plante)
        ]], JSON_UNESCAPED_UNICODE);
        exit();
    }
}
