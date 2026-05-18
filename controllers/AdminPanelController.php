<?php
require_once __DIR__ . '/Controller.php';

class AdminPanelController extends Controller {
    private $userModel;
    private $user;
    private $adminRank;
    private $permisiuni;

    function __construct($action, $parameters = []) {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->requireAdmin();

        match($action) {
            'renderTemplate' => $this->renderTemplate(),

            // Servicii web — returneaza JSON
            'getUseriNormali'=> $this->getUseriNormali(),
            'getAdminiInferiori' => $this->getAdminiInferiori(),
            'getLectii' => $this->getLectii(),
            'getDrafturi' => $this->getDrafturi(),
            'promoveaza' => $this->promoveaza(),
            'retrogradeaza' => $this->retrogradeaza(),
            'bana' => $this->bana(),

            default => $this->view->sendError('Actiune invalida', 404)
        };
    }

    private function requireAdmin(){
        if(!isset($_SESSION['user_id'])) {
            header('Location: /Proiect-Tehnologii-Web/index.php');
            exit();
        }

        $rank = $this->model->getAdminRank($_SESSION['user_id']);
        if($rank = null) {
            header('Location: /Proiect-Tehnologii-Web/index.php');
            exit();
        }

        $this->user = $_SESSION['user_id'];
        $this->adminRank  = $rank;
        $this->permisiuni = $rank;
    }

    private function renderTemplate(){
        $data = [
            'username' => htmlspecialchars($this->userModel->getUsername($this->user)),
            'rank'=> $this->adminRank,
            'show_useri'  => $this->permisiuni['can_manage_users'] ? 'block' : 'none',
            'show_admini' => $this->permisiuni['can_manage_admins'] ? 'block' : 'none',
        ];
        echo $this->view->renderTemplate(
            __DIR__ . '/../templates/admin_panel.tpl',
            $data
        );
    }


    private function getUseriNormali(){
        if(!$this->permisiuni['can_manage_users']) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }
        $users = $this->model->getUseriNormali();
        $this->view->sendJson($users);
    }

    private function getAdminiInferiori(){
        if(!$this->permisiuni['can_manage_admins']) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }
        $admini = $this->model->getAdminiInferiori($this->adminRank);
        $this->view->sendJson($admini);
    }


    private function getLectii(){
        $lectii = $this->model->getLectiiProprii($this->user);
        $this->view->sendJson($lectii);
    }


    private function getDrafturi(){
        $drafturi = $this->model->getDrafturi($this->user);
        $this->view->sendJson($drafturi);
    }


    private function promoveaza(){
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if(!$this->permisiuni['can_manage_users'] && !$this->permisiuni['can_manage_admins']) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;
        $newRank  = $_POST['new_rank']  ?? 0;

        if(!$targetId || $newRank < 1 || $newRank >= $this->adminRank) {
            $this->view->sendError('Date invalide sau rank insuficient');
            return;
        }
        if(!$this->model->poateGestiona($this->adminRank, $targetId)) {
            $this->view->sendError('Nu poti gestiona acest utilizator');
            return;
        }

        $this->model->promoveazaLaAdmin($targetId, $newRank);
        $this->view->sendSuccess('Utilizator promovat cu succes');
    }


    private function retrogradeaza(){
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if(!$this->permisiuni['can_manage_admins']) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;
        if(!$targetId) {
            $this->view->sendError('Date invalide');
            return;
        }
        if(!$this->model->poateGestiona($this->adminRank, $targetId)) {
            $this->view->sendError('Nu poti gestiona acest utilizator');
            return;
        }

        $this->model->retrogradeaza($targetId);
        $this->view->sendSuccess('Admin retrogradat la user normal');
    }


    private function bana(): void {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if(!$this->permisiuni['can_manage_users']) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;
        if(!$targetId) {
            $this->view->sendError('Date invalide');
            return;
        }
        if(!$this->model->poateGestiona($this->adminRank, $targetId)) {
            $this->view->sendError('Nu poti bana acest utilizator');
            return;
        }

        $this->model->banUser($targetId);
        $this->view->sendSuccess('Utilizator banat');
    }
}