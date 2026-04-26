<?php
    require_once 'includes/init.php';

    $eroare = null;

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = $_POST['username'];
        $parola = $_POST['parola'];
        $parola_confirmare = $_POST['parola_confirmare'];
        $email = $_POST['email'];

        if(empty($username) || empty($parola) || empty($parola_confirmare) || empty($email)){
            $eroare = "Completează toate câmpurile!";
        } elseif ($parola !== $parola_confirmare){
            $eroare = "Parolele nu coincid!";
        } else {
            $check = DB::getRow("SELECT id FROM utilizatori WHERE username = ?", [$username]);
            
            if($check){
                $eroare = "Numele de utilizator există deja!";
            } else {
                $parola_criptata = password_hash($parola, PASSWORD_DEFAULT);

                DB::execute("INSERT INTO utilizatori (username, parola, email) VALUES (?, ?, ?)", [$username, $parola_criptata, $email]);
                $user_id = DB::lastInsertId();

                DB::execute("INSERT INTO utilizatori_normali (id_utilizator) VALUES (?)", [$user_id]);

                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                header("Location: index.php");
                exit();
            }
        }
    }
?>