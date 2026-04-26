<?php require_once __DIR__ . '/includes/logic/lectie_logic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($lectie['titlu']) ?> - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lectie.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <main>
        <!-- Lectii > Categorie > Titlu lectie -->
        <div class="info-lectie">
            <a href="index.php">Lecții</a> ›
            <a href="lista_lectii.php?categorie=<?= $lectie['id_categorie'] ?>">
                <?= htmlspecialchars($lectie['categorie']) ?>
            </a> ›
            <span><?= htmlspecialchars($lectie['titlu']) ?></span>
        </div>

        <!-- badge uri cu categoria si dificultatea -->
        <div class="badges">
            <span class="badge-categorie"><?= htmlspecialchars($lectie['categorie']) ?></span>
            <span class="badge-dificultate"><?= htmlspecialchars($lectie['dificultate']) ?></span>
        </div>

        <h1><?= htmlspecialchars($lectie['titlu']) ?></h1>
        <p class="descriere"><?= htmlspecialchars($lectie['descriere']) ?></p>

        <!-- continutul lectiei -->
        <div class="continut">
            <?php foreach ($campuri as $camp): ?>

                <?php if ($camp['tip'] == 1): ?>
                    <!-- tip 1: paragraf de text -->
                    <p><?= nl2br(htmlspecialchars($camp['continut'])) ?></p>

                <?php elseif ($camp['tip'] == 2): ?>
                    <!-- tip 2: imagine -->
                    <?php if ($camp['imagine']): ?>
                        <img src="<?= htmlspecialchars($camp['imagine']) ?>" class="imagine-mijloc" alt="Imagine lecție">
                    <?php endif; ?>

                <?php elseif ($camp['tip'] == 3): ?>
                    <!-- tip 3: sfat practic -->
                    <div class="sfat-practic">
                        <p class="sfat-titlu">Sfat practic</p>
                        <p><?= nl2br(htmlspecialchars($camp['sfat_practic'])) ?></p>
                    </div>

                <?php elseif ($camp['tip'] == 4): ?>
                    <!-- tip 4: sectiune cu 2 coloane -->
                    <?php $col = json_decode($camp['continut'], true); ?>
                    <div class="sectiune-2col-preview">
                        <div class="coloana-preview">
                            <?php if ($col['tip_stanga'] === 'text'): ?>
                                <p><?= nl2br(htmlspecialchars($col['text_stanga'])) ?></p>
                            <?php elseif ($col['img_stanga']): ?>
                                <img src="<?= htmlspecialchars($col['img_stanga']) ?>" class="imagine-lateral" alt="Imagine">
                            <?php endif; ?>
                        </div>
                        <div class="coloana-preview">
                            <?php if ($col['tip_dreapta'] === 'text'): ?>
                                <p><?= nl2br(htmlspecialchars($col['text_dreapta'])) ?></p>
                            <?php elseif ($col['img_dreapta']): ?>
                                <img src="<?= htmlspecialchars($col['img_dreapta']) ?>" class="imagine-lateral" alt="Imagine">
                            <?php endif; ?>
                        </div>
                    </div>

                <?php endif; ?>

            <?php endforeach; ?>
        </div>

        <!-- momentul propice -->
        <?php if($lectie['moment_propice']): ?>
            <div class="moment-propice">
                <p class="moment-titlu">Momentul propice</p>
                <p><?= htmlspecialchars($lectie['moment_propice']) ?></p>
            </div>
        <?php endif; ?>

        <!-- butonul de test care apare doar daca esti logat -->
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="test.php?lectie=<?= $lectie['id'] ?>" class="buton-test">Mergi la test</a>
        <?php endif; ?>
    </main>
</body>
</html>