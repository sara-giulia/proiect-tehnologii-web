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

// toate lectiile publicate cu testul lor
$stmt = $conn->prepare("
    SELECT l.id, l.titlu, t.premiu,
    (SELECT g.id FROM gradina g 
     WHERE g.id_utilizator = ? AND g.id_lectie = l.id 
     LIMIT 1) AS castigat
    FROM lectii l
    JOIN teste t ON t.id_lectie = l.id
    WHERE l.status = 'publicata'
    ORDER BY l.id_categorie, l.id
");
$stmt->execute([$_SESSION['user_id']]);
$plante = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grădina mea - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/gradina.css">
</head>
<body>
    <nav>
        <a href="index.php">Gardening Tutor</a>
        <a href="#">Lecții</a>
        <a href="gradina.php">Grădina mea</a>
        <a href="clasament.php">Clasament</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="profil.php">Contul meu: <?= $_SESSION['username'] ?></a>
        <?php else: ?>
            <a href="login.php">Intră în cont</a>
        <?php endif; ?>
    </nav>

    <main>
        <h1>Grădina mea</h1>
        <p class="subtitlu">Completează lecțiile pentru a-ți umple grădina!</p>

        <div class="gradina-grid">
            <?php foreach ($plante as $planta): ?>
                <?php if (!$planta['premiu']) continue; ?>
                <div class="planta <?= $planta['castigat'] ? 'castigata' : 'blocata' ?>">
                    <div class="planta-imagine">
                        <?php if ($planta['premiu']): ?>
                            <img src="<?= htmlspecialchars($planta['premiu']) ?>" alt="<?= htmlspecialchars($planta['titlu']) ?>">
                        <?php endif; ?>
                        <?php if (!$planta['castigat']): ?>
                            <div class="lacat">🔒</div>
                        <?php endif; ?>
                    </div>
                    <p class="planta-nume"><?= htmlspecialchars($planta['titlu']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
