<?php

require_once __DIR__ . '/Controller.php';

class ProfilController extends Controller {

    private $user_id;
    private $user;
    private $isAdmin;
    private $rank = 0;

    private $userModel;

    public function __construct($action = 'renderPage') {
        parent::__construct();

        if ($action === 'getJson') {
            $auth = getAuthUser();
            $this->user_id = (int)($auth->user_id ?? 0);
            $this->loadUser();
            $this->getJson();
            return;
        }

        $this->userModel = new UserModel();
        if(!$this->userModel->verifyIfConnected()) {
            exit();
        }

        $auth = getAuthUser();
        $this->user_id = (int)($auth->user_id ?? 0);
        $this->loadUser();
        $this->renderProfil();
    }

    private function getJson(): void {
        if ($this->isAdmin) {
            $data = [
                'id'          => $this->user_id,
                'username'    => $this->user['username'],
                'email'       => $this->user['email'],
                'poza_profil' => $this->user['poza_profil'] ?? null,
                'rol'         => 'admin',
                'rang'        => $this->rank,
                'luna'        => (new DateTime($this->user['data_inregistrare']))->format('m/Y')
            ];
        } else {
            $data = [
                'id'                 => $this->user_id,
                'username'           => $this->user['username'],
                'email'              => $this->user['email'],
                'poza_profil'        => $this->user['poza_profil'] ?? null,
                'rol'                => 'utilizator',
                'puncte'             => (int)$this->user['puncte'],
                'lectii_completate'  => (int)$this->model->getLectiiCompletate($this->user_id),
                'plante_castigate'   => (int)$this->model->getPlanteCastigate($this->user_id),
                'pozitie_clasament'  => (int)$this->model->getPozitie($this->user_id),
                'activitate_recenta' => $this->model->getActivitate($this->user_id),
                'progres_categorii'  => $this->model->getProgresCategori($this->user_id),
                'luna'               => (new DateTime($this->user['data_inregistrare']))->format('m/Y')
            ];
        }
        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit();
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
            'user_id' => $this->user_id,
        ]);
    }
}
