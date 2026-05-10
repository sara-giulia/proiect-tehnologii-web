<?php

require_once __DIR__ . '/Controller.php';

class LectieController extends Controller {

    public function __construct() {
        parent::__construct();

        // verifica daca exista id in URL
        if(!isset($_GET['id'])) {
            header("Location: " . DIRECTORY_SITE . "/index.php");
            exit();
        }

        $id = (int) $_GET['id'];

        // ia datele din model
        $lectie = $this->model->getLectie($id);

        if(!$lectie) {
            header("Location: " . DIRECTORY_SITE . "/index.php");
            exit();
        }

        $campuri = $this->model->getCampuri($id);
        $test = $this->model->getTest($id);

        $this->view->render(
            $lectie,
            $campuri,
            $test,
            $_SESSION['username'] ?? null,
            $_SESSION['user_id'] ?? null
        );
    }
}

