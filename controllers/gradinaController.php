<?php

require_once __DIR__ . '/Controller.php';

class GradinaController extends Controller {

    private $userModel;

    public function __construct($action = 'renderPage') {
        parent::__construct();

        if ($action === 'getJson') {
            $this->getJson((int)$_SESSION['user_id']);
            return;
        }

        $this->userModel = new UserModel();
        if(!$this->userModel->verifyIfConnected()) {
            exit();
        }

        $this->view->render($_SESSION['username'] ?? null, (int)$_SESSION['user_id']);
    }

    private function getJson(int $user_id): void {
        $plante = $this->model->getPlante($user_id);
        $castigate = count(array_filter($plante, fn($p) => $p['castigat']));
        echo json_encode(['success' => true, 'data' => [
            'plante'    => $plante,
            'castigate' => $castigate,
            'total'     => count($plante)
        ]], JSON_UNESCAPED_UNICODE);
        exit();
    }
}

