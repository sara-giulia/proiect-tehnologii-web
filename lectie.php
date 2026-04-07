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
            <?= $lectie['continut'] ?>
        </div>

        <?php if($lectie['imagine_1']): ?>
        <img src="<?= $lectie['imagine_1'] ?>" alt="Imagine principala" class="imagine-principala">

        <?php endif; ?>

        <?php if($lectie['text_1']): ?>
            <p class="text-principal"><?= $lectie['text_1'] ?></p>
        <?php endif; ?>

        <?php if($lectie['sfat_practic']): ?>
            <div class="sfat-practic">
                <p class="sfat-titlu">Sfat practic</p>
                <p><?= $lectie['sfat_practic'] ?></p>
            </div>
        <?php endif; ?>

        <?php if($lectie['imagine_2'] || $lectie['text_2']): ?>
            <div class="sectiune-img-text">
                <img src="<?= $lectie['imagine_2'] ?>" alt="Imagine 2">
                <p><?= $lectie['text_2'] ?></p>
            </div>
        <?php endif; ?>

        <?php if($lectie['imagine_3'] || $lectie['text_3']): ?>
            <div class="sectiune-text-img">
                <p><?= $lectie['text_3'] ?></p>
                <img src="<?= $lectie['imagine_3'] ?>" alt="Imagine 3">
            </div>
        <?php endif; ?>

        <?php if($lectie['imagine_4'] || $lectie['text_4']): ?>
            <div class="sectiune-img-text">
                <img src="<?= $lectie['imagine_4'] ?>" alt="Imagine 4">
                <p><?= $lectie['text_4'] ?></p>
            </div>
        <?php endif; ?>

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