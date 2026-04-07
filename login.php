<?php
    session_start();
    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = $_POST["username"];
        $password = $_POST["parola"];

        if(empty($username) || empty($password)){
            echo '<span style="color: red;">Completează toate câmpurile!</span>';
        } else {
            $check = $conn->prepare("SELECT * FROM utilizatori WHERE username = ?");
            $check->execute([$username]);
            $user = $check->fetch(PDO::FETCH_ASSOC);

            if(!$user){
                echo '<span style="color: red;">Nu s-a găsit utilizatorul!</span>';
            } else {
                if(password_verify($password, $user['parola'])){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: index.php");
                    exit();
                } else {
                    echo '<span style="color: red;">Parolă incorectă!</span>';
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/login.css">    
</head>
<body class="loginbody">
    <div class="login">
        <h1>Login</h1>
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="parola" placeholder="Parolă">
            <button type="submit">Autentifică-te</button>
            <p class="textul-meu">Nu ai cont? <a href="register.php">Înregistrează-te</a></p>
        </form>
    </div>
    
</body>
</html>