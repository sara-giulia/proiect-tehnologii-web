<?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "gat");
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
            <!-- <a href="#" class="card">
                <img src="images/semanat.png" alt="Semănat">
                <span>Semănat</span>
            </a>
            <a href="#" class="card">
                <img src="images/irigare.png" alt="Irigare">
                <span>Irigare</span>
            </a>
            <a href="#" class="card">
                <img src="images/ingrijire.png" alt="Îngrijire">
                <span>Îngrijire</span>
            </a>
            <a href="#" class="card">
                <img src="images/sol.png" alt="Sol">
                <span>Sol și îngrășăminte</span>
            </a>
            <a href="#" class="card">
                <img src="images/unelte.png" alt="Unelte">
                <span>Unelte</span>
            </a> -->
            <?php
            $sql = mysqli_query($conn, "SELECT * FROM categorii");
            while ($categorie = mysqli_fetch_assoc($sql)) {
            ?>
                <a href="#" class="card">
                    <img src="<?= $categorie['imagine'] ?>" alt="<?= $categorie['nume'] ?>">
                    <span><?= $categorie['nume'] ?></span>
                </a>
            <?php } ?>
        </div>
    </main>

</div>
    
</body>
</html>