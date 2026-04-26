<?php require_once 'includes/logic/index_logic.php'; ?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Acasă</title>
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
            <a href="index.php">Gardening Tutor</a>
            <a href="#categorii">Lecții</a>
            <a href="gradina.php">Grădina mea</a>
            <a href="clasament.php">Clasament</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="profil.php">Contul meu: <?= htmlspecialchars($_SESSION['username']) ?></a>
            <?php else: ?>
                <a href="login.php">Intră în cont</a>
            <?php endif; ?>
        </nav>

        <div class="categorii" id="categorii">
            <?php foreach ($categorii as $categorie): ?>
                <a href="lista_lectii.php?categorie=<?= $categorie['id'] ?>" class="card">
                    <img src="<?= htmlspecialchars($categorie['imagine']) ?>" alt="<?= htmlspecialchars($categorie['nume']) ?>">
                    <span><?= htmlspecialchars($categorie['nume']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>