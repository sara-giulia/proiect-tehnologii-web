<?php

class AuthModel {

    // cauta utilizatorul dupa username sau email
    public function getUser($username) {
        return DB::getRow("SELECT * FROM utilizatori WHERE username = ? OR email = ?", 
            [$username, $username]);
    }

    // verifica daca username ul e deja folosit
    public function checkUsername($username) {
        return DB::getRow("SELECT id FROM utilizatori WHERE username = ?", [$username]);
    }

    // verifica daca email ul e deja folosit
    public function checkEmail($email) {
        return DB::getRow("SELECT id FROM utilizatori WHERE email = ?", [$email]);
    }

    // creeaza utilizator nou
    public function createUser($username, $parola_criptata, $email) {
        try {
            DB::beginTransaction();
            
            DB::execute("INSERT INTO utilizatori (username, parola, email) VALUES (?, ?, ?)", 
                [$username, $parola_criptata, $email]);
            $user_id = DB::lastInsertId();
            
            DB::execute("INSERT INTO utilizatori_normali (id_utilizator) VALUES (?)", [$user_id]);
            
            DB::commit();
            return $user_id;
            
        } catch(Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // creeaza intrare in utilizatori_normali
    public function createNormalUser($user_id) {
        DB::execute("INSERT INTO utilizatori_normali (id_utilizator) VALUES (?)", [$user_id]);
    }
}


