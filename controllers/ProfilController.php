<?php

require_once __DIR__ . '/Controller.php';

class ProfilController extends Controller {

    private $user_id;
    private $user;
    private $isAdmin;
    private $rank = 0;
    private $eroare = null;
    private $succes = null;

    public function __construct() {
        parent::__construct();

        // doar utilizatorii autentificati pot vedea profilul
        if(!isset($_SESSION['user_id'])) {
            header("Location: " . DIRECTORY_SITE . "/login.php");
            exit();
        }

        $this->user_id = $_SESSION['user_id'];
        $this->loadUser();

        // proceseaza formularul de modificare
        if($_SERVER['REQUEST_METHOD'] == "POST") {
            $this->handlePost();
        }

        $this->renderProfil();
    }

    // incarca datele utilizatorului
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

    // proceseaza modificarile de profil
    private function handlePost() {
        $username = !empty($_POST['username']) ? $_POST['username'] : $this->user['username'];
        $email = !empty($_POST['email']) ? $_POST['email'] : $this->user['email'];
        $parola_noua = $_POST['parola_noua'] ?? '';
        $parola_confirmare = $_POST['parola_confirmare'] ?? '';

        // verifica daca username e deja folosit de altcineva
        if($this->model->checkUsername($username, $this->user_id)) {
            $this->eroare = "Username-ul este deja folosit!";
            return;
        }

        // actualizeaza username si email
        $this->model->updateUser($username, $email, $this->user_id);

        // actualizeaza parola daca a completat campul
        if(!empty($parola_noua)) {
            if($parola_noua !== $parola_confirmare) {
                $this->eroare = "Parolele nu coincid!";
                return;
            }
            $this->model->updateParola(password_hash($parola_noua, PASSWORD_DEFAULT), $this->user_id);
        }

        // upload poza profil
        if(isset($_FILES['poza_profil']) && $_FILES['poza_profil']['error'] === 0 && $_FILES['poza_profil']['size'] > 0) {
            $ext = strtolower(pathinfo($_FILES['poza_profil']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, ['jpg','jpeg','png','webp'])) {
                if(!is_dir('images/profil')) mkdir('images/profil', 0777, true);
                $cale = 'images/profil/' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['poza_profil']['tmp_name'], $cale);
                $this->model->updatePoza($cale, $this->user_id);
            }
        }

        $_SESSION['username'] = $username;
        $this->succes = "Profilul a fost actualizat!";
        $this->loadUser();
    }

    // randeaza pagina de profil
    private function renderProfil() {
        $data = [
            'user' => $this->user,
            'isAdmin' => $this->isAdmin,
            'rank' => $this->rank,
            'eroare' => $this->eroare,
            'succes' => $this->succes,
            'luna' => (new DateTime($this->user['data_inregistrare']))->format('m/Y'),
            'lectii_completate' => 0,
            'plante_castigate' => 0,
            'pozitie' => null,
            'activitate' => [],
            'progres_categorii' => []
        ];

        // statistici doar pentru utilizatori normali
        if(!$this->isAdmin) {
            $data['lectii_completate'] = $this->model->getLectiiCompletate($this->user_id);
            $data['plante_castigate'] = $this->model->getPlanteCastigate($this->user_id);
            $data['pozitie'] = $this->model->getPozitie($this->user_id);
            $data['activitate'] = $this->model->getActivitate($this->user_id);
            $data['progres_categorii'] = $this->model->getProgresCategori($this->user_id);
        }

        $this->view->render($data);
    }
}

