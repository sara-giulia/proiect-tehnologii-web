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
        if(isset($_SESSION['user_id'])) {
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
        session_destroy();
        header("Location: /Proiect-Tehnologii-Web/");
        exit();
    }

    // proceseaza formularul de login
    private function handleLogin() {
        if($_SERVER['REQUEST_METHOD'] == "POST") {
            $username = $_POST['username'] ?? '';
            $parola = $_POST['parola'] ?? '';

            if(empty($username) || empty($parola)) {
                $this->eroare = "Completează toate câmpurile!";
            } else {
                // cauta utilizatorul dupa username sau email
                $user = $this->model->getUser($username);

                if(!$user) {
                    $this->eroare = "Nu s-a găsit utilizatorul!";
                } elseif(!password_verify($parola, $user['parola'])) {
                    $this->eroare = "Parolă incorectă!";
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];

                    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
                    if(str_contains($accept, 'application/json')) {
                        $token = JwtHelper::generateToken((int)$user['id'], $user['email'] ?? '');
                        header('Authorization: Bearer ' . $token);
                    }

                    header("Location: /Proiect-Tehnologii-Web/");
                    exit();
                }
            }
        }

        $this->view->renderLogin($this->eroare);
    }

    // proceseaza formularul de register
    private function handleRegister() {
        if($_SERVER['REQUEST_METHOD'] == "POST") {
            $username = $_POST['username'] ?? '';
            $parola = $_POST['parola'] ?? '';
            $parola_confirmare = $_POST['parola_confirmare'] ?? '';
            $email = $_POST['email'] ?? '';

            if(empty($username) || empty($parola) || empty($parola_confirmare) || empty($email)) {
                $this->eroare = "Completează toate câmpurile!";
            } elseif($parola !== $parola_confirmare) {
                $this->eroare = "Parolele nu coincid!";
            } elseif($this->model->checkUsername($username)) {
                $this->eroare = "Username-ul este deja folosit!";
            } elseif($this->model->checkEmail($email)) {
                $this->eroare = "Email-ul este deja folosit!";
            } else {
                $parola_criptata = password_hash($parola, PASSWORD_DEFAULT);
                $user_id = $this->model->createUser($username, $parola_criptata, $email);

                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                header("Location: /Proiect-Tehnologii-Web/");
                exit();
            }
        }

        $this->view->renderRegister($this->eroare);
    }
}

