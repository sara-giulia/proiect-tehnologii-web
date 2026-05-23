<?php

require_once __DIR__ . '/Controller.php';

class ProfilController extends Controller {

    private $user_id;
    private $user;
    private $isAdmin;
    private $rank = 0;

    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();

        if(!$this->userModel->verifyIfConnected()) {
            exit();
        }

        $this->user_id = $_SESSION['user_id'];
        $this->loadUser();
        $this->renderProfil();
    }

    private function loadUser() {
        $admin = $this->model->getAdmin($this->user_id);
        if($admin) {
            $this->user = $admin;
            $this->isAdmin = true;
            $this->rank = (int) $admin['rank'];
        } else {
            $this->user = $this->model->getNormalUser($this->user_id);
            $this->isAdmin = false;
            $this->rank = 0;
        }
    }

    private function renderProfil() {
        $this->view->render([
            'user'    => $this->user,
            'isAdmin' => $this->isAdmin,
            'rank'    => $this->rank,
        ]);
    }
}

