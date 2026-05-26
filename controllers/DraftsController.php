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

        $auth = getAuthUser();
        if(!$auth || !$auth->user_id) {
            header("Location: /Proiect-Tehnologii-Web/login");
            exit();
        }

        if(!$this->userModel->verifyIfAdmin()) {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }

        $this->view->render($auth->username ?? null, (int)$auth->user_id);
    }

    private function getJson(): void {
        $auth = getAuthUser();
        $drafts = $this->model->getDrafts((int)($auth->user_id ?? 0));
        echo json_encode(['success' => true, 'data' => $drafts], JSON_UNESCAPED_UNICODE);
        exit();
    }
}
