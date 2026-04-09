<?php
    session_start();
    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    $sql = $conn->query("SELECT * FROM categorii");
    $categorii = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/index.css">    

</head>
<body class="homebody">

    <main>
        <div class="banner">
            <div class="banner-text">
                <h1>Gardening Tutor</h1>
                <p>Învață grădinăritul pas cu pas - descoperă tehnici, sfaturi și activități pentru orice nivel.</p>
                <a href="#categorii" class="buton">Începe acum</a>
            </div>
        </div>

        <nav>
            <a href="#">Gardening Tutor</a>
            <a href="#">Lecții</a>
            <a href="#">Grădina mea</a>
            <a href="clasament.php">Clasament</a>
             <?php if(isset($_SESSION['user_id'])): ?>
                <a href="profil.php">Contul meu: <?= $_SESSION['username'] ?></a>
            <?php else: ?>
                <a href="login.php">Intră în cont</a>
            <?php endif; ?>
        </nav>

        <div class="categorii" id="categorii">
            <?php foreach ($categorii as $categorie): ?>
                <a href="lista_lectii.php?categorie=<?= $categorie['id'] ?>" class="card">
                    <img src="<?= $categorie['imagine'] ?>" alt="<?= $categorie['nume'] ?>">
                    <span><?= $categorie['nume'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </main>

</div>
    
</body>
</html>