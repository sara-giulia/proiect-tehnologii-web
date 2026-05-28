<?php

require_once __DIR__ . '/Controller.php';

class AuthController extends Controller {

    private $eroare = null;
    private $action;

    public function __construct($action) {
        parent::__construct();
        $this->action = $action;

        if($action === 'logout') {
            $this->handleLogout();
            return;
        }

        // daca e deja logat redirecteaza la index
        if(getAuthUser() !== null) {
            header("Location: /Proiect-Tehnologii-Web/");
            exit();
        }

        if($action === 'login') {
            $this->handleLogin();
        } else {
            $this->handleRegister();
        }
    }

    // proceseaza logout
    private function handleLogout() {
        setcookie('gat_token', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
        header("Location: /Proiect-Tehnologii-Web/");
        exit();
    }

    private function handleLogin() {
        $this->view->renderLogin($this->eroare);
    }

    private function handleRegister() {
        $this->view->renderRegister($this->eroare);
    }
}
