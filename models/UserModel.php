<?php
    class UserModel{

        // ATENTIE: face redirect + exit() daca user-ul nu e logat. Nu returneaza niciodata false in practica.
        public function verifyIfConnected(){
            $auth = getAuthUser();
            if(!$auth || !$auth->user_id) {
            header("Location: " . app_url('/login'));
            exit();

            }
            return true;
        }

        // True doar daca user-ul e logat SI exista in utilizatori_normali SI NU e admin
        public function verifyIfNormalUser(){
            if(!$this->verifyIfConnected() || $this->verifyIfAdmin()){
                return false;
            }
            $auth = getAuthUser();
            // JOIN cu utilizatori_normali => admin-ii nu apar (sunt doar in tabela admin)
            $userQuery = "SELECT u.* FROM utilizatori u JOIN utilizatori_normali un ON u.id = un.id_utilizator WHERE u.id = ?";
            $user = DB::getRow($userQuery, [$auth->user_id]);
            if(!$user) {
                return false;
            }
            return true;
        }

        // True daca user-ul curent (din JWT) e admin. Garanteaza si autentificarea (vezi verifyIfConnected)
        public function verifyIfAdmin(){
            if(!$this->verifyIfConnected()){
                return false;
            }
            $auth = getAuthUser();
            return $this->isAdministrator($auth->user_id);
        }
        public function getUsername($user_id){
            $userQuery = 'SELECT username from utilizatori WHERE id = ?';
            return DB::getRow($userQuery, [$user_id])['username'];

        }

        // Existenta unei intrari in tabela "admin" pentru user_id-ul dat = user-ul e admin
        public function isAdministrator($user_id){
            $userQuery = "SELECT u.* FROM utilizatori u
                         JOIN admin a ON u.id = a.id_utilizator
                         WHERE u.id = ?";
            $user = DB::getRow($userQuery, [$user_id]);
            if(!$user) {
                return false;
            }
            return true;
        }

        // Status-ul de ban e stocat in utilizatori.status_cont (enum 'Activ'/'Banned')
        public function isBanned($user_id){
            $userQuery = "SELECT * FROM utilizatori WHERE status_cont = ? AND id = ?";
            $user = DB::getRow($userQuery, ['Banned', $user_id]);
            if(!$user){
                return false;
            }
            return true;
        }

        /*
            Verifica daca un utilizator are un test activ asociat lectiei, check util pentru
            a preveni utilizatorul din a accesa continutul unei lectii in timp ce da testul
        */

        public function hasActiveAttempt($user_id, $lessonId){
            // Adminii nu sunt "blocati" - pot vedea lectia oricand pentru moderare/verificare
            if($this->isAdministrator($user_id)){
                return false;
            }
            $attemptQuery = "SELECT COUNT(*) as cnt FROM test_attempt ta
                                JOIN teste t ON t.id = ta.id_test
                                JOIN lectii l ON l.id = t.id_lectie
                                WHERE ta.id_utilizator = ? 
                                AND t.id_lectie = ? 
                                AND ta.attempt_status = 'IN_PROGRES'
                                ";
            $row = DB::getRow($attemptQuery, [$user_id, $lessonId])['cnt'] ?? 0;
            return $row > 0;
            
        }






    }
