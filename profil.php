<?php
    session_start();
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }
    $stmt = $conn->prepare("SELECT u.*, un.puncte FROM utilizatori u
        JOIN utilizatori_normali un ON u.id = un.id_utilizator WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $normal_user = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $conn->prepare("SELECT u.* FROM utilizatori u
        JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if($admin) {
        $user = $admin;
        $isAdmin = true;
    } else {
        $user = $normal_user;
        $isAdmin = false;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contul meu</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/profil.css"> 
</head>
<body>
    <main>
        <div class="profil">
            <h1>Contul meu</h1>
            <p>Username: <span><?= $user['username'] ?></span></p>
            <?php if(!$isAdmin): ?>
            <p>Puncte: <span><?= $user['puncte'] ?></span></p>
            <?php endif; ?>
            <a href="#" class="buton-gradina">Grădina mea</a>
            <a href="logout.php" class="buton-logout">Ieșire din cont</a>
            <a href="rss.php">Abonare RSS</a>
            <?php if($isAdmin): ?>
                <a href="create_lesson.php" class="buton-admin">Panou de administrare</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>