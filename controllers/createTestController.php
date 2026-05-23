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
    
    switch ($action){
        case 'renderTemplate':      $this->renderTemplate();    break;
        case 'storeData':           $this->storeData();         break;
        case 'preview':             $this->previewTest();       break;
        case 'loadData':            $this->loadData();          break;

        default:
            $this->view->sendJson([
                'success' => false,
                'message' => 'Actiune invalida.'
            ]);
        break;
    }


}



    private function requiresAdmin(){
        if($this->userModel->verifyIfAdmin()==false){
            header("Location: /Proiect-Tehnologii-Web/");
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
            'lectii' => $this->buildOptions($lectii),
            'eroare' =>  $this->error,
            'display_eroare' => $this->display_eroare,
            'succes' =>  $this->success,
            'display_succes' => $this->display_succes,
            'username' => htmlspecialchars($this->userModel->getUsername($this->user)),
            'punctaj_maxim' => isset($_SESSION['form_data']['punctaj_maxim']) ? $_SESSION['form_data']['punctaj_maxim'] : '',
            'punctaj_minim' => isset($_SESSION['form_data']['punctaj_minim']) ? $_SESSION['form_data']['punctaj_minim'] : '',
            'timp_limita' => isset($_SESSION['form_data']['timp_limita']) ? $_SESSION['form_data']['timp_limita'] : '',
            'lectie' => isset($_SESSION['form_data']['lectie']) ? $_SESSION['form_data']['lectie'] : ''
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
            unset($_SESSION["form_data"]);
            $this->view->sendApiJson([
                "success" => true
            ]);
        }
        else{
            $_SESSION['error_message'] = $submitTest['message'];
            $_SESSION['display_eroare'] = "inline";
            $_SESSION['form_data'] = $this->model->getFormData();
            $this->view->sendApiJson([
                "success" => false
            ]);
        }
    }

    private function previewTest(){
        $data = $this->model->getPreviewData();
        $this->view->sendJson($data);
    }

    private function loadData(){
        if(!isset($_SESSION['form_data'])){
            $this->view->sendJson(['message' => 'No data']);
        }
        else{
            $data = $_SESSION['form_data'];
            $this->view->sendJson($data);
        }
    }

    
}
