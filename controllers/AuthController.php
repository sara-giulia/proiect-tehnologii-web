<?php

require_once __DIR__ . '/Controller.php';

class AuthController extends Controller {

    public function __construct($action) {
        parent::__construct();

        // Logout-ul nu are pagina - sterge cookie-ul si redirecteaza la home
        if($action === 'logout') {
            $this->handleLogout();
            return;
        }

        // Daca user-ul e deja autentificat, /login si /register n-au sens => trimite la home
        if(getAuthUser() !== null) {
            header("Location: " . app_url('/'));
            exit();
        }

        // Routerul trimite "login" sau "register" - oricare altceva ar fi neasteptat, dar e tratat ca register
        if($action === 'login') {
            $this->view->renderLogin();
        } else {
            $this->view->renderRegister();
        }
    }

    // Sterge cookie-ul JWT pe partea de browser (expires in trecut = stergere imediata)
    private function handleLogout() {
        setcookie('gat_token', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,      // cookie inaccesibil din JS (protectie XSS)
            'samesite' => 'Strict'   // cookie nu se trimite pe requesturi cross-site (protectie CSRF)
        ]);
        header("Location: " . app_url('/'));
        exit();
    }
}
