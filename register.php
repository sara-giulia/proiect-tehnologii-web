<?php
    session_start();
    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = $_POST['username'];
        $parola = $_POST['parola'];
        $parola_confirmare = $_POST['parola_confirmare'];

        if(empty($username) || empty($parola) || empty($parola_confirmare)){
            echo '<span style="color: red;">Completează toate câmpurile!</span>';
        } elseif ($parola !== $parola_confirmare){
            echo '<span style="color: red;">Parolele nu coincid!</span>';
        } else {
            $check = $conn->prepare("SELECT id FROM utilizatori WHERE username = ?");
            $check->execute([$username]);
            
            if($check->fetch()){
                echo '<span style="color: red;">Numele de utilizator exista deja!</span>';
            } else {
                $parola_criptata = password_hash($parola, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO utilizatori (username, parola) VALUES (?, ?)");
                $stmt->execute([$username, $parola_criptata]);
                $user_id = $conn->lastInsertId();

                $stmt = $conn->prepare("INSERT INTO utilizatori_normali (id_utilizator) VALUES (?)");
                $stmt->execute([$user_id]);

                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                header("Location: index.php");
                exit();
            }
        }
    }
?>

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
            <input type="password" name="parola" placeholder="Parolă">
            <input type="password" name="parola_confirmare" placeholder="Confirmare parolă">
            <button type="submit">Creează cont</button>
            <p class="textul-meu">Ai deja cont? <a href="login.php">Autentifică-te</a></p>
        </form>
    </div>

</body>
</html>