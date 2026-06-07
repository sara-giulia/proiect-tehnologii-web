<?php

require_once __DIR__ . '/Controller.php';

class IndexController extends Controller {

    public function __construct() {
        parent::__construct(); // creeaza $this->model (IndexModel) si $this->view (IndexView)

        $categorii = $this->model->getCategorii(); // lista categoriilor afisate pe homepage

        $auth = getAuthUser(); // null daca vizitatorul nu e autentificat (cookie JWT lipsa/invalid)
        $this->view->render(
            $categorii,
            $auth ? $auth->username : null, // pentru salutul din header
            $auth ? $auth->user_id : null   // pentru link-urile catre profilul propriu
        );
    }
}

