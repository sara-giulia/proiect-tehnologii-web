<?php
require_once  __DIR__ . "/Controller.php";

class CreateTestController extends Controller{
    private $userModel;
    private $user;

    private $error;
    private $success;
    private $display_succes;
    private $display_eroare;

    function __construct($action, $parameters){
        parent::__construct();

    $this->userModel = new UserModel();

    $this->requiresAdmin();

    $this->error   = $_SESSION['error_message'] ?? '';
    $this->success = $_SESSION['success_message'] ?? '';
    $this->display_succes = $_SESSION['display_success'] ?? 'none';
    $this->display_eroare = $_SESSION['display_eroare'] ?? 'none';
    $_SESSION['error_message']   = '';
    $_SESSION['success_message'] = '';
    $_SESSION['display_eroare'] = 'none';
    $_SESSION['display_success'] = 'none';
    
    if($action=="renderTemplate"){
        $this->renderTemplate();
    }

    if($action== "storeData"){
        
        $this->storeData();
        }


    if($action == "preview"){
        $this->previewTest();
    }

    if($action == "loadPreviewData"){
        $this->loadPreviewData();
    }

}



    private function requiresAdmin(){
        if($this->userModel->verifyIfAdmin()==false){
            header("Location: index.php");
            exit();
        }
        $this->user = $_SESSION['user_id'];
    }

    private function buildOptions($lectii) {
        $options = '';
        foreach ($lectii as $lectie) {
            $options = $options . "<option value='{$lectie['id']}'>" . htmlspecialchars($lectie['titlu']) . "</option>";
        }
        return $options;
    }

    private function renderTemplate(){
        $lectii = $this->model->getLectii();
        $data = [
            'lectie' => $this->buildOptions($lectii),
            'eroare' =>  $this->error,
            'display_eroare' => $this->display_eroare,
            'succes' =>  $this->success,
            'display_succes' => $this->display_succes,
            'username' => htmlspecialchars($this->userModel->getUsername($this->user))
        ];

        echo $this->view->renderTemplate(__DIR__. "/../templates/create_test.tpl" ,$data);
    }


    private function storeData(){
        $data = $this->model->getTestData();
        $submitTest = $this->model->verifyTestData($data, $this->user);
        if($submitTest['success'] == true){
            $this->model->createFullTest($data);
            $_SESSION['success_message'] = "Test creat cu succes";
            $_SESSION['display_success'] = "inline";
            header("Location: create_test2.php");
            exit();
        }
        else{
            $_SESSION['error_message'] = $submitTest['message'];
            $_SESSION['display_eroare'] = "inline";
            header("Location: create_test2.php");
            exit();
        }
    }

    private function previewTest(){
        $data = $this->model->getPreviewData();
        $this->view->sendJson($data);
    }

    private function loadPreviewData(){
        if(!isset($_SESSION['preview_data'])){
            http_response_code(404);
            echo json_encode(['error' => 'No preview data in session']);
        exit;
        }
        $data = $_SESSION['preview_data'];
        $this->view->sendJson($data);
    }

    
}