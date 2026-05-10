<?php

require_once __DIR__ . '/Controller.php';

class ListaLectiiController extends Controller {

    public function __construct() {
        parent::__construct();

        // verifica daca exista id categorie in URL
        if(!isset($_GET['categorie'])) {
            header("Location: " . DIRECTORY_SITE . "/index.php");
            exit();
        }

        $id_categorie = (int) $_GET['categorie'];

        // ia datele din model
        $categorie = $this->model->getCategorie($id_categorie);

        if(!$categorie) {
            header("Location: " . DIRECTORY_SITE . "/index.php");
            exit();
        }

        $lectii = $this->model->getLectii($id_categorie);

        // randeaza view ul
        $this->view->render(
            $categorie,
            $lectii,
            $_SESSION['username'] ?? null,
            $_SESSION['user_id'] ?? null
        );
    }
}