<?php
    $conn = mysqli_connect("localhost", "root", "", "gat");

    // - mysqli_connect e o functie php care conecteaza la mysql 
    // - parametri: 
    //     "localhost" - unde e serverul bd ului 
    //     "root" - utilizatorul mysql 
    //     "" - parola (in xamp e goala implicit)
    //     "gat" - numele bazei de date la care te conectezi


    if(!$conn){
        die("Eroare la conexiunea cu bd:" . mysqli_connect_error()); // . e concatenare
    }  // die e un fel de exit

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        // - $_SERVER e o variabila creata automat de php de fiecare data cand acceseaza cineva o pagina
        //         si contine informatii despre cererea facuta de browser
        //         - mai exista si $_SERVER['REQUEST_URI'] si $_SERVER['REMOTE_ADDR']
        // - $_POST contine tot ce trimite formularul
        // - in php orice variabila incepe cu $
        // - $_ inseamna ca e variabila super globala 

        $username = $_POST['username'];
        $parola = $_POST['parola'];
        $parola_confirmare = $_POST['parola_confirmare'];

        if(empty($username) || empty($parola) || empty($parola_confirmare)){
            echo '<span style="color: red;">Completează toate câmpurile!</span>';
        } elseif ($parola !== $parola_confirmare){
            echo '<span style="color: red;">Parolele nu coincid!</span>';
        } else {
            $check = mysqli_prepare($conn, "SELECT id FROM utilizatori WHERE username = ?");
            $check->bind_param("s", $username);
            $check->execute();
            $rezultat = $check->get_result();
            
            if($rezultat->num_rows > 0){
                echo '<span style="color: red;">Numele de utilizator exista deja!</span>';
            } else {
                $parola_criptata = password_hash($parola, PASSWORD_DEFAULT);
                // PASSWORD_DEFAULT  e ce algoritm pt criptare sa foloseasca

                $stmt = mysqli_prepare($conn, "INSERT INTO utilizatori (username, parola) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $parola_criptata); // ss e pt ca ambele valori sunt stringuri
                $stmt->execute();
                $user_id = mysqli_insert_id($conn); // ia id-ul utilizatorului proaspat creat
                $stmt = mysqli_prepare($conn, "INSERT INTO utilizatori_normali (id_utilizator) VALUES (?)");
                $stmt->bind_param("i", $user_id); // i e pt ca e un integer
                $stmt->execute();

                echo '<span style="color: lime;">Cont creat cu succes!</span>'; 
                
            }

        }
    }
?> 
<!-- 
    - tot ce pui in php il vede xampp nu browserul
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/login.css">    
    <title>GaT</title>
</head>
<body class="registerbody">
    <div class="inregistrare">
    <h1>Înregistrare</h1>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" autocomplete="off">
            <!-- 
                - input creeaza o tabela in care poti scrie
                - type="text" spune ca e o casuta normala de tip text (daca era type password punea punctulete)
                - name e numele casutei
                - placeholder e textul care apare in casuta inainte sa scrii 
            -->
            <input type="password" name="parola" placeholder="Parolă">
            <input type="password" name="parola_confirmare" placeholder="Confirmare parolă">
            <button type="submit">Creează cont</button>
            <p class="textul-meu">Ai deja cont? <a href="login.php">Autentifică-te</a></p>
        </form>
    </div>

</body>
</html>