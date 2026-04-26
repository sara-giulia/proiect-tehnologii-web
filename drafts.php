<?php require_once __DIR__ . '/includes/logic/drafts_logic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drafturi - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lista_lectii.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <main>
        <h1>Drafturi</h1>

        <div class="lista-lectii">
            <?php if (empty($drafts)): ?>
                <p>Nu ai niciun draft salvat.</p>
            <?php else: ?>
                <?php foreach ($drafts as $lectie): ?>
                <!-- fiecare draft duce la pagina de editare -->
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