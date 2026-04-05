<?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "gat");

    if(!$conn){
        die ("Eroare la conectare la bd:" . mysqli_connect_error());
    }

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = $_POST["username"];
        $password = $_POST["parola"];

        if(empty($username) || empty($password)){
            echo "Completează toate câmpurile!";
        } else{

            $check = mysqli_prepare($conn, " SELECT * FROM utilizatori WHERE username = ?");
            $check->bind_param("s", $username);
            $check->execute();  
            $rezultat = $check->get_result();

            if($rezultat->num_rows === 0){
                echo "Nu s-a găsit utilizatorul";
            } else {
                $user = $rezultat->fetch_assoc(); // ia primul rand din query si l transforma intr un array asociativ si poti sa i iei coloanele
                if(password_verify($password, $user['parola'])){
                    $_SESSION['user_id'] = $user['id'];;
                    $_SESSION['username'] = $user['username'];

                    echo '<span style="color: lime;">Autentificat cu succes!</span>';

                    header("Location: index.php");
                    exit();
                } else{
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