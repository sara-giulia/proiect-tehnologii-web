<?php

require_once __DIR__ . '/Controller.php';

class GradinaController extends Controller {

    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();

        if(!$this->userModel->verifyIfConnected()) {
            exit();
        }

        $user_id = $_SESSION['user_id'];
        $plante = $this->model->getPlante($user_id);

        // numara plantele castigate
        $total = count($plante);
        $castigate = count(array_filter($plante, fn($p) => $p['castigat']));

        // grupeaza plantele pe categorii
        $pe_categorii = [];
        foreach($plante as $planta) {
            $pe_categorii[$planta['categorie']][] = $planta;
        }

        $this->view->render(
            $plante,
            $pe_categorii,
            $castigate,
            $total,
            $_SESSION['username'] ?? null,
            $user_id
        );
    }
}

