<?php

require_once __DIR__ . '/Controller.php';

class ToateLectiiController extends Controller {

    public function __construct() {
        parent::__construct();

        $auth     = getAuthUser();
        $user_id  = $auth->user_id  ?? null;
        $username = $auth->username ?? null;

        $categorii  = $this->model->getCategoriiCuNumar();
        $total      = $this->model->getTotalLectii();
        $completate = null;
        if ($user_id) {
            $completate = $this->model->getLectiiCompletate($user_id);
        }

        $this->view->render($categorii, $total, $completate, $username, $user_id);
    }
}
