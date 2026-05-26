<?php

require_once __DIR__ . '/Controller.php';

class IndexController extends Controller {

    public function __construct() {
        parent::__construct();

        $categorii = $this->model->getCategorii();

        $auth = getAuthUser();
        $this->view->render(
            $categorii,
            $auth ? $auth->username : null,
            $auth ? $auth->user_id : null
        );
    }
}

