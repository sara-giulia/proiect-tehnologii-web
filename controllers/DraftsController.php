<?php

require_once __DIR__ . '/Controller.php';

class DraftsController extends Controller {

    public function __construct() {
        parent::__construct();

        // doar adminii pot vedea drafturi
        if(!isset($_SESSION['user_id'])) {
            header("Location: /Proiect-Tehnologii-Web/login.php");
            exit();
        }

        if(!$this->model->getAdmin($_SESSION['user_id'])) {
            header("Location: /Proiect-Tehnologii-Web/index.php");
            exit();
        }

        $drafts = $this->model->getDrafts($_SESSION['user_id']);

        $this->view->render($drafts, $_SESSION['username']);
    }
}

