<?php

require_once __DIR__ . '/Controller.php';

class DraftsController extends Controller {

    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();

        if(!isset($_SESSION['user_id'])) {
            header("Location: /Proiect-Tehnologii-Web/login.php");
            exit();
        }

        if(!$this->userModel->verifyIfAdmin()) {
            header("Location: /Proiect-Tehnologii-Web/index.php");
            exit();
        }

        $drafts = $this->model->getDrafts($_SESSION['user_id']);
        $this->view->render($drafts, $_SESSION['username']);
    }
}

