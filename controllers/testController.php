<?php

require_once  __DIR__ . "/Controller.php";

class TestController extends Controller{

    private $userModel;
    private $user;
    
    private $test_id;

    function __construct($action, $parameters){
        parent::__construct();
    $this->userModel = new UserModel();
    $this->requireNormalUser();
    $this->requireTest();
    if($action == "startTest"){
        $this->startTest();
    }

    }

    private function requireNormalUser(){
        if($this->userModel->verifyIfNormalUser()==false){
            header("Location: index.php");
            exit();
        }
        $this->user = $_SESSION['user_id'];
    }

    private function requireTest(){
        $this->test_id = $this->model->getTestId();
        if($this->model->userFirstTest($this->test_id, $this->user)==false){
            header("Location: index.php");
            exit();
        }
    }

    private function startTest(){
        $data = $this->model->getTestData($this->test_id);
        $this->view->sendJson($data);
    }

}