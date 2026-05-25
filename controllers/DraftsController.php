<?php

require_once __DIR__ . '/Controller.php';

class DraftsController extends Controller {

    private $userModel;

    public function __construct($action = 'renderPage') {
        parent::__construct();
        $this->userModel = new UserModel();

        if ($action === 'getJson') {
            $this->getJson();
            return;
        }

        if(!isset($_SESSION['user_id'])) {
            header("Location: /Proiect-Tehnologii-Web/login");
            exit();
        }

        if(!$this->userModel->verifyIfAdmin()) {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }

        $this->view->render($_SESSION['username'], $_SESSION['user_id']);
    }

    private function getJson(): void {
        $drafts = $this->model->getDrafts((int)$_SESSION['user_id']);
        echo json_encode(['success' => true, 'data' => $drafts], JSON_UNESCAPED_UNICODE);
        exit();
    }
}

