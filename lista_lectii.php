<?php
    session_start();
    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    $id_categorie = (int) $_GET['categorie'];

    $stmt = $conn->prepare("SELECT c.nume AS categorie, c.descriere, c.imagine_banner FROM categorii c WHERE c.id = ?");
    $stmt->execute([$id_categorie]);
    $categorie = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$categorie) {
        header("Location: index.php");
        exit();
    }

    $lectii = $conn->prepare("SELECT l.*,
        COALESCE(
            NULLIF(l.imagine_banner, ''),
            (SELECT cl.imagine FROM campuri_lectie cl 
            WHERE cl.id_lectie = l.id 
            AND cl.imagine IS NOT NULL AND cl.imagine != '' 
            ORDER BY cl.ordine ASC LIMIT 1)
        ) AS poza_card
        FROM lectii l 
        WHERE l.id_categorie = ? AND l.status = 'publicata' 
        ORDER BY l.data_publicare DESC");
    $lectii->execute([$id_categorie]);
    $lectii = $lectii->fetchAll(PDO::FETCH_ASSOC);
    
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($categorie['categorie']) ?> - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lista_lectii.css">
</head>
<body>
    <nav>
        <a href="index.php">Gardening Tutor</a>
        <a href="#">Lecții</a>
        <a href="#">Grădina mea</a>
        <a href="clasament.php">Clasament</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="profil.php">Contul meu: <?= $_SESSION['username'] ?></a>
        <?php else: ?>
            <a href="login.php">Intră în cont</a>
        <?php endif; ?>
    </nav>

    <main>
        <?php if ($categorie['imagine_banner']): ?>
            <div class="banner-categorie">
                <img src="<?= htmlspecialchars($categorie['imagine_banner']) ?>" alt="<?= htmlspecialchars($categorie['categorie']) ?>">
                <div class="banner-text">
                    <h1><?= htmlspecialchars($categorie['categorie']) ?></h1>
                    <p><?= htmlspecialchars($categorie['descriere']) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="lista-lectii">
            <?php if (empty($lectii)): ?>
                <p>Nu există lecții în această categorie încă.</p>
            <?php else: ?>
                <?php foreach ($lectii as $lectie): ?>
                <a href="lectie.php?id=<?= $lectie['id'] ?>" class="card-lectie">
                    <div class="card-lectie-imagine">
                        <?php if ($lectie['poza_card']): ?>
                            <img src="<?= htmlspecialchars($lectie['poza_card']) ?>" alt="<?= htmlspecialchars($lectie['titlu']) ?>">
                        <?php else: ?>
                            <div class="imagine-placeholder-card"></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-lectie-info">
                        <h2><?= htmlspecialchars($lectie['titlu']) ?></h2>
                        <p><?= htmlspecialchars($lectie['descriere']) ?></p>
                        <span class="badge-dificultate"><?= htmlspecialchars($lectie['dificultate']) ?></span>
                    </div>
                    <span class="card-lectie-arrow">›</span>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>


