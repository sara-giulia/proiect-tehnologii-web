<?php
    session_start();
    require_once 'bd/db.php';

    $eroare = null;

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = $_POST['username'];
        $parola = $_POST['parola'];

        if(empty($username) || empty($parola)){
            $eroare = "Completează toate câmpurile!";
        } else {
            $user = DB::getRow("SELECT * FROM utilizatori WHERE username = ?", [$username]);

            if(!$user){
                $eroare = "Nu s-a găsit utilizatorul!";
            } else {
                if(password_verify($parola, $user['parola'])){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: index.php");
                    exit();
                } else {
                    $eroare = "Parolă incorectă!";
                }
            }
        }
    }
?>