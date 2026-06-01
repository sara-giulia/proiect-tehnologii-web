<?php
require_once  __DIR__ . "/Controller.php";

class CreateTestController extends Controller{
    private $userModel;
    private $user;

    private $error;
    private $success;
    private $lessonId;
    private $display_succes;
    private $display_eroare;

    function __construct($action, $parameters){
        parent::__construct();

    $this->userModel = new UserModel();

    $this->requiresAdmin();


    $this->error   = '';
    $this->success = '';
    $this->display_succes = 'none';
    $this->display_eroare = 'none';
    $this->lessonId = $_GET['id'] ?? null;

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
        $auth = getAuthUser();
        $this->user = (int)($auth->user_id ?? 0);
    }

    private function buildOptions() {
        $lessonOptions = [];
        if($this->lessonId !== null){
            $lesson = $this->model->getLessonIfAuthor($this->lessonId, $this->user) ?? 0;
            if($lesson){
                $lessonOptions[] = [
                    'lectie_id' => $lesson['id'],
                    'titlu' => $lesson['titlu']
                ];
                return $lessonOptions;
            }
        }
        $lessonOptions = $this->model->buildLessonOptions();
        return $lessonOptions;
        
    }

    private function renderTemplate(){
        $data = [
            'lectii' => $this->buildOptions(),
            'eroare' =>  $this->error,
            'display_eroare' => $this->display_eroare,
            'succes' =>  $this->success,
            'display_succes' => $this->display_succes,
            'username' => $this->userModel->getUsername($this->user),
            'user_id'  => $this->user,
            'punctaj_maxim' => '',
            'punctaj_minim' => '',
            'timp_limita' => ''
        ];

        echo $this->view->renderTemplate(__DIR__. "/../templates/create_test.tpl" ,$data);
    }


    private function storeData(){
        $data = $this->model->getTestData();
        $submitTest = $this->model->verifyTestData($data, $this->user);
        if($submitTest['success'] == true){
            $this->model->createFullTest($data);
            $this->view->sendApiJson([
                "success" => true,
                "lectie_slug" => (new LectieModel())->getLessonSlug($data['lectie'])
            ]);
        }
        else{
            $this->view->sendApiJson([
                "success" => false,
                "message" => $submitTest['message']
            ]);
        }
    }

    private function previewTest(){
        $data = $this->model->getPreviewData();
        $this->view->sendJson($data);
    }

    private function loadData(){
        $this->view->sendJson(['message' => 'No data']);
    }


}
