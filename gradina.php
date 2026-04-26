<?php require_once __DIR__ . '/includes/logic/gradina_logic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Grădina mea</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/gradina.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <main>
        <div class="gradina-header">
            <div>
                <h1>Grădina mea</h1>
                <p class="subtitlu">Completează lecțiile pentru a-ți umple grădina!</p>
            </div>
            <div class="statistici">
                <span class="stat-numar"><?= $castigate ?>/<?= $total ?></span>
                <span class="stat-label">plante obținute</span>
            </div>
        </div>
        <div class="progress-bar-container">
            <div class="progress-bar" style="width: <?= $total > 0 ? round(($castigate / $total) * 100) : 0 ?>%"></div>
        </div>

        <?php if(empty($plante)): ?>
            <p class="gol">Nu există lecții cu premii momentan.</p>
        <?php else: ?>
            <?php foreach($pe_categorii as $categorie => $plante_cat): ?>
                <div class="categorie-sectiune">
                    <h2><?= htmlspecialchars($categorie) ?></h2>
                    <div class="gradina-grid">
                        <?php foreach($plante_cat as $planta): ?>
                            <a href="lectie.php?id=<?= $planta['id'] ?>" class="planta <?= $planta['castigat'] ? 'castigata' : 'blocata' ?>">
                                <div class="planta-imagine">
                                    <img src="<?= htmlspecialchars($planta['premiu']) ?>" alt="<?= htmlspecialchars($planta['titlu']) ?>">
                                    <?php if(!$planta['castigat']): ?>
                                        <div class="lacat">🔒</div>
                                    <?php endif; ?>
                                </div>
                                <p class="planta-nume"><?= htmlspecialchars($planta['titlu']) ?></p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>