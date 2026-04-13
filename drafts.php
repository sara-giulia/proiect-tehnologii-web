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

    $stmt = $conn->prepare("SELECT u.* FROM utilizatori u JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$admin) {
        header("Location: index.php");
        exit();
    }

    $drafts = $conn->prepare("SELECT l.*, c.nume AS categorie FROM lectii l 
        JOIN categorii c ON l.id_categorie = c.id
        WHERE l.id_autor = ? AND l.status = 'draft'
        ORDER BY l.data_publicare DESC");
    $drafts->execute([$_SESSION['user_id']]);
    $drafts = $drafts->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drafturi - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lista_lectii.css">
</head>
<body>
    <nav>
        <a href="index.php">Gardening Tutor</a>
        <a href="#">Lecții</a>
        <a href="clasament.php">Clasament</a>
        <a href="profil.php">Contul meu</a>
    </nav>

    <main>
        <h1>Drafturi</h1>

        <div class="lista-lectii">
            <?php if (empty($drafts)): ?>
                <p>Nu ai niciun draft salvat.</p>
            <?php else: ?>
                <?php foreach ($drafts as $lectie): ?>
                <a href="create_lesson.php?id=<?= $lectie['id'] ?>" class="card-lectie">
                    <div class="card-lectie-info">
                        <h2><?= htmlspecialchars($lectie['titlu']) ?></h2>
                        <p><?= htmlspecialchars($lectie['descriere']) ?></p>
                        <span class="badge-dificultate"><?= htmlspecialchars($lectie['dificultate']) ?></span>
                        <span class="badge-categorie"><?= htmlspecialchars($lectie['categorie']) ?></span>
                    </div>
                    <span class="card-lectie-arrow">›</span>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>