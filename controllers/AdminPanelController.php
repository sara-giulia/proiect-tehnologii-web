<?php
require_once __DIR__ . '/Controller.php';


    /*
        Controler pentru panoul administrativ al site-ului.
        Primeste ca parametru actiunea primite din API sau ruta, si apeleaza functia corespunzatoare.
        Daca actiunea nu este valida, returneaza un mesaj de eroare.
        Daca utilizatorul nu este admin, redirectioneaza catre pagina principala.
    */

class AdminPanelController extends Controller {
    private $userModel;
    private $user;
    private $adminRank;

    function __construct($action, $parameters = []) {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->requireAdmin();
        
        switch ($action) {
            case 'renderTemplate':      $this->renderTemplate();    break;
            case 'getNormalUsers':      $this->getNormalUsers();    break;
            case 'getInferiorAdmins':   $this->getInferiorAdmins(); break;
            case 'getAllAdmins':        $this->getAllAdmins();      break;
            case 'getLessons':          $this->getLessons();        break;
            case 'getOtherLessons':     $this->getOtherLessons();   break;
            case 'getDrafts':           $this->getDrafts();         break;
            case 'updateRank':          $this->updateRank();        break;
            case 'removeAdmin':         $this->removeAdmin();       break;
            case 'banUser':             $this->banUser();           break;
            case 'unbanUser':           $this->unbanUser();         break;
            case 'getAdminData':        $this->getAdminData();      break;
            case 'deleteLesson':        $this->deleteLesson();      break;
            case 'getBannedUsers':      $this->getBannedUsers();    break;
            case 'deleteTest':          $this->deleteTest();        break;
            
            default : 
                $this->view->sendError('Actiune invalida', 404);
                break;
        }
    }

    /*
        Verifica permisiunile utilizatorului. Daca acesta nu este admin, sau are un rang invalid, acesta intors la
        pagina de pornire.

        Daca trece de verificari, se salveaza rang-ul si id-ul utilizatorului apelant.
    */

    private function requireAdmin(){
        $auth = getAuthUser();
        if(!$auth || !$auth->user_id) {
            header('Location: ' . app_url('/'));
            exit();
        }

        $rank = $this->model->getAdminRank($auth->user_id);
        if($rank == null) {
            header('Location: ' . app_url('/'));
            exit();
        }

        $this->user = $auth->user_id;
        $this->adminRank  = $rank;
    }

    /*
        Functia de randare a paginii. Unele sectiuni ale paginii vor fi randate doar daca anumite conditii sunt 
        implinite. In momentul actual, spre exemplu, doar un admin de rang mai mare ca 1 poate vedea panoul de
        gestionare al utilizatorilor si al adminilor. 
    */

    private function renderTemplate(){
        $data = [
            'username'    => $this->userModel->getUsername($this->user),
            'user_id'     => $this->user,
            'rank'        => $this->adminRank,
            'show_users'  => $this->adminRank > 1 ? 'block' : 'none',
            'show_admins' => $this->adminRank > 1 ? 'block' : 'none',
        ];
        echo $this->view->renderTemplate(
            __DIR__ . '/../templates/admin_panel.tpl',
            $data
        );
    }

    /*
        Va trimite lista utilizatoriilor de pe site, daca apelantul are permiusiunea de a-i gestiona. 
    */

    private function getNormalUsers(){
        if($this->adminRank<2) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }
        $users = $this->model->getNormalUsers();
        $this->view->sendJson($users);
    }

    /*
        Va trimite lista adminilor de rang inferior, daca apelantul are rang suficient de mare incat sa poata
        sa-i administreze.

    */

    private function getInferiorAdmins(){
        if($this->adminRank< 2) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }
        $admini = $this->model->getInferiorAdmins($this->adminRank);
        $this->view->sendJson($admini);
    }

    /*

    */

    private function getAllAdmins(){
        $admini = $this->model->getAllAdmins();
        $this->view->sendJson($admini);
    }


    private function getLessons(){
        $lectii = $this->model->getOwnedLessons($this->user);
        $this->view->sendJson($lectii);
    }

    private function getOtherLessons(){
        $lectii = $this->model->getOtherManageableLessons($this->user, $this->adminRank);
        $this->view->sendJson($lectii);
    }


    private function getDrafts(){
        $drafturi = $this->model->getDrafts($this->user);
        $this->view->sendJson($drafturi);
    }


    private function updateRank(){
        if($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if($this->adminRank < 2) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;
        $newRank  = $_POST['new_rank']  ?? 0;

        if(!$targetId){
            $this->view->sendError('Target id invalid', 400);
            return;
        }
        if($newRank < 1 || $newRank >= $this->adminRank) {
            $this->view->sendError('Rang invalid', 400);
            return;
        }

        if(!$this->model->targetCanBeManaged($this->adminRank, $targetId)) {
            $this->view->sendError('Nu aveti permisiunea de a gestiona acest utilizator!', 403);
            return;
        }

        $isAdmin = $this->userModel->isAdministrator($targetId);

        $this->model->updateRank($targetId, $newRank, $isAdmin);
        $this->view->sendSuccess('Rang actualizat cu success');
    }

    private function deleteLesson(){
        if($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if($this->adminRank == null ) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;

        if(!$targetId){
            $this->view->sendError('Target id invalid', 400);
            return;
        }

        if(!$this->model->lessonCanBeManaged($targetId, $this->adminRank, $this->user)) {
            $this->view->sendError('Nu aveti permisiunea de a sterge aceasta lectie!', 403);
            return;
        }

        $this->model->deleteLesson($targetId);
        $this->view->sendSuccess('Lectie stearsa cu succes');
    }

    private function deleteTest(){
        if($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if($this->adminRank == null ) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;

        if(!$targetId){
            $this->view->sendError('Target id invalid', 400);
            return;
        }

        $lessonId = $this->model->getLessonIdByTestId($targetId);

        if(!$lessonId) {
            $this->view->sendError('Testul nu exista', 404);
            return;
        }

        if(!$this->model->lessonCanBeManaged($lessonId, $this->adminRank, $this->user)) {
            $this->view->sendError('Nu aveti permisiunea de a sterge aceasta lectie!', 403);
            return;
        }

        $this->model->deleteTest($targetId);
        $this->view->sendSuccess('Test sters cu succes');
    }


    private function removeAdmin(){
        if($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            $this->view->sendError('Metoda invalida', 400);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;
        if(!$targetId) {
            $this->view->sendError('Target id invalid', 400);
            return;
        }
        if(!$this->model->targetCanBeManaged($this->adminRank, $targetId)) {
            $this->view->sendError('Nu aveti permisiunea de a gestiona acest utilizator!', 403);
            return;
        }

        if(!$this->userModel->isAdministrator($targetId)) {
            $this->view->sendError('Utilizatorul selectat nu este admin!', 400);
            return;
        }

        $this->model->removeAdmin($targetId);
        $this->view->sendSuccess('Admin eliminat cu success!');
    }


    private function banUser(): void {
        if($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if(!$this->model->canBanUsers($this->adminRank)) {
            $this->view->sendError('Permisiuni insuficiente', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;
        if(!$targetId) {
            $this->view->sendError('Target id invalid', 400);
            return;
        }
        if($this->userModel->isBanned($targetId)) {
            $this->view->sendError('Utilizatorul a fost deja banat!', 400);
            return;
        }
        if(!$this->model->targetCanBeManaged($this->adminRank, $targetId)) {
            $this->view->sendError('Nu poti bana acest utilizator', 403);
            return;
        }

        if($this->userModel->isAdministrator($targetId)) {
            $this->view->sendError('Adminii nu pot fi banati!', 400);
            return;
        }
        
        $banned = true;

        $this->model->changeAccountStatus($targetId, $banned);
        $this->view->sendSuccess('Utilizator banat cu success');
    }

        private function unbanUser(){
        if($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
            $this->view->sendError('Metoda invalida');
            return;
        }
        if(!$this->model->canBanUsers($this->adminRank)) {
            $this->view->sendError('Permisiuni insuficiente', 403);
            return;
        }

        $targetId = $_POST['target_id'] ?? 0;
        if(!$targetId) {
            $this->view->sendError('Target id invalid', 400);
            return;
        }
        if(!$this->userModel->isBanned($targetId)) {
            $this->view->sendError('Utilizatorul nu este banat', 400);
            return;
        }
        $banned = false;

        $this->model->changeAccountStatus($targetId, $banned);
        $this->view->sendSuccess('Utilizator unbanat cu success');
    }

    private function getAdminData(){
        $this->view->sendJson([
            'rank' => $this->adminRank
        ]);
    }

    private function getBannedUsers(){
        if($this->adminRank<2) {
            $this->view->sendError('Acces interzis', 403);
            return;
        }
        $users = $this->model->getBannedUsers();
        $this->view->sendJson($users);
    }

}
