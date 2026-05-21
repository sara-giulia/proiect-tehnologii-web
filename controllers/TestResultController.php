<?php

class TestResultController extends Controller {
    private $userModel;
    private $user;

    public function __construct($attempt_id) {
        parent::__construct();

        $this->userModel = new UserModel();

        if(!$this->userModel->verifyIfConnected()) {
            header("Location: /Proiect-Tehnologii-Web/login");
            exit();
        }

        $this->user = $_SESSION['user_id'];

        $result = $this->model->getResult($attempt_id, $this->user);

        if(!$result || $result['attempt_status'] !== 'FINALIZAT') {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }

        $this->view->render($result, $this->userModel->getUsername($this->user));
    }
}
