<?php
    class UserController extends Controller {
        public function __construct($action, $parameters){
            parent::__construct();
            if($action=="verifyIfAdmin"){
                $this->verifyIfAdmin($parameters);
            }
        }

        private function verifyIfAdmin($parameters){
            if($this->model->verifyIfAdmin() == false){
                header("Location: /Proiect-Tehnologii-Web/");
                exit();
            }
            $auth = getAuthUser();
            return $auth->user_id ?? null;
        }
    }