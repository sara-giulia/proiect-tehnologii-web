<?php

require_once __DIR__ . '/Controller.php';

class ClasamentController extends Controller {

    public function __construct() {
        parent::__construct();

        $rezultat = $this->model->getRezultat();

        $this->view->render(
            $rezultat,
            $_SESSION['username'] ?? null,
            $_SESSION['user_id'] ?? null
        );
    }
}

