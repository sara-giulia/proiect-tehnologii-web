<?php
    class UserModel{
        public function __construct(){
        }
        public function verifyIfConnected(){
            if(!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            return false;
            }
            return true;
        }

        public function verifyIfNormalUser(){
            if(!$this->verifyIfConnected()){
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
        




        
    }
 