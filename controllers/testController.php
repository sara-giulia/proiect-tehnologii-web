<?php

require_once  __DIR__ . "/Controller.php";

class TestController extends Controller{

    private $userModel;
    private $user;

    function __construct($action, $test_id){
        parent::__construct();
    $this->userModel = new UserModel();
    $this->requireNormalUser();
    $this->verifyTest($test_id);
    if($action == "startTest"){
        $this->startTest($test_id);
    }
    if($action == "renderTemplate"){
        $this->renderTemplate($test_id);

    }
    }

    private function requireNormalUser(){
        if($this->userModel->verifyIfNormalUser()==false){
            header("Location: " . DIRECTORY_SITE . "index.php");
            exit();
        }
        $this->user = $_SESSION['user_id'];
    }

    private function verifyTest($test_id){
        if($this->model->userFirstTest($test_id, $this->user)==false){
            echo 'NOT YOUR FIRST TEST BOY';
            //header("Location: index.php");
            exit();
        }
    }

    private function startTest($test_id){
        $data = $this->model->getTestData($test_id);
        $test_attempt = $this->startAttempt($test_id);
        $data['test_attempt'] = $test_attempt;
        $this->view->sendJson($data);
    }

    private function startAttempt($test_id){
        return $this->model->startAttempt($test_id, $this->user);
    }

    private function renderTemplate($test_id){
        $data = [
            'titlu_lectie' => $this->model->getTestLesson($test_id)['titlu']
        ];

        echo $this->view->renderTemplate(__DIR__. "/../templates/test.tpl" ,$data);
    }

}