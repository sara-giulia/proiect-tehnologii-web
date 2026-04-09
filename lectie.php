<?php
    session_start();
    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    $id = (int) $_GET['id'];

    $stmt = $conn->prepare("SELECT l.*, c.nume AS categorie FROM lectii l JOIN categorii c ON l.id_categorie = c.id WHERE l.id = ?");
    $stmt->execute([$id]);
    $lectie = $stmt->fetch(PDO::FETCH_ASSOC);

    $campuri = $conn->prepare("SELECT * FROM campuri_lectie WHERE id_lectie = ? ORDER BY ordine ASC");
    $campuri->execute([$id]);
    $campuri = $campuri->fetchAll(PDO::FETCH_ASSOC);

    if(!$lectie) {
        header("Location: index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecție</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lectie.css">
</head>
<body>
    <nav>
        <a href="index.php">Gardening Tutor</a>
        <a href="#">Lecții</a>
        <a href="#">Grădina mea</a>
        <a href="clasament.php">Clasament</a>
        <?php if(isset($_SESSION['id_user'])): ?>
            <a href="profil.php">Contul meu: <?= $_Session['username'] ?></a>
        <?php else: ?>
            <a href="login.php">Intra în cont</a>
        <?php endif; ?>
    </nav>

    <main>
        <div class="info-lectie">
            <a href="#">Lectii</a> ›
            <a href="#"><?= htmlspecialchars($lectie['categorie']) ?></a> ›
            <span><?= htmlspecialchars($lectie['titlu']) ?></span>
        </div>

        <div class="badges">
            <span class="badge-categorie"><?= htmlspecialchars($lectie['categorie']) ?></span>
            <span class="badge-dificultate"><?= htmlspecialchars($lectie['dificultate']) ?></span>
        </div>

        <h1><?= htmlspecialchars($lectie['titlu']) ?></h1>
        <p class="descriere"><?= htmlspecialchars($lectie['descriere']) ?></p>

        <div class="continut">
        <?php foreach ($campuri as $camp): ?>

            <?php if ($camp['tip'] == 1): ?>
                <p><?= nl2br(htmlspecialchars($camp['continut'])) ?></p>

            <?php elseif ($camp['tip'] == 2): ?>
                <?php if ($camp['imagine']): ?>
                    <img src="<?= htmlspecialchars($camp['imagine']) ?>" class="imagine-mijloc">
                <?php endif; ?>

            <?php elseif ($camp['tip'] == 3): ?>
                <div class="sfat-practic">
                    <p class="sfat-titlu">Sfat practic</p>
                    <p><?= nl2br(htmlspecialchars($camp['sfat_practic'])) ?></p>
                </div>

            <?php elseif ($camp['tip'] == 4): ?>
                <?php $col = json_decode($camp['continut'], true); ?>
                <div class="sectiune-2col-preview">
                    <div class="coloana-preview">
                        <?php if ($col['tip_stanga'] === 'text'): ?>
                            <p><?= nl2br(htmlspecialchars($col['text_stanga'])) ?></p>
                        <?php else: ?>
                            <?php if ($col['img_stanga']): ?>
                                <img src="<?= htmlspecialchars($col['img_stanga']) ?>" class="imagine-lateral">
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="coloana-preview">
                        <?php if ($col['tip_dreapta'] === 'text'): ?>
                            <p><?= nl2br(htmlspecialchars($col['text_dreapta'])) ?></p>
                        <?php else: ?>
                            <?php if ($col['img_dreapta']): ?>
                                <img src="<?= htmlspecialchars($col['img_dreapta']) ?>" class="imagine-lateral">
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

            <?php endif; ?>

        <?php endforeach; ?>
        </div>

        <?php if($lectie['moment_propice']): ?>
            <div class="moment-propice">
                <p class="moment-titlu">Momentul propice</p>
                <p><?= $lectie['moment_propice'] ?></p>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="test.php?lectie=<?= $lectie['id'] ?>" class="buton-test">Mergi la test</a>
        <?php endif; ?>
    </main>
</body>
</html>