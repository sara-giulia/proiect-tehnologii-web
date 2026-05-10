<?php

require_once __DIR__ . '/Controller.php';

class IndexController extends Controller {

    public function __construct() {
        parent::__construct();

        $categorii = $this->model->getCategorii();

        $this->view->render(
            $categorii,
            $_SESSION['username'] ?? null,
            $_SESSION['user_id'] ?? null
        );
    }
}

