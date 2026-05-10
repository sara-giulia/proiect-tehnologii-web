<?php
    class UserModel{
        public function __construct(){
        }
        public function verifyIfConnected(){
            if(!isset($_SESSION['user_id'])) {
            header("Location: /Proiect-Tehnologii-Web/login.php");
            exit();
            return false;
            }
            return true;
        }

        public function verifyIfNormalUser(){
            if(!$this->verifyIfConnected() || $this->verifyIfAdmin()){
                return false;
            }
            $userQuery = "SELECT u.* FROM utilizatori u JOIN utilizatori_normali un ON u.id = un.id_utilizator WHERE u.id = ?";
            $user = DB::getRow($userQuery, [$_SESSION['user_id']]);
            if(!$user) {
                return false;
            }
            return true;
        }

        public function verifyIfAdmin(){
            if(!$this->verifyIfConnected()){
                return false;
            }
            $userQuery = "SELECT u.* FROM utilizatori u JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?";
            $user = DB::getRow($userQuery, [$_SESSION['user_id']]);
            if(!$user) {
                return false;
            }
            return true;
    }
        public function getUsername($user_id){
            $userQuery = 'SELECT username from utilizatori WHERE id = ?';
            return DB::getRow($userQuery, [$user_id])['username'];

        }
        




        
    }
 