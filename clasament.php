<?php require_once __DIR__ . '/includes/logic/clasament_logic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Clasament</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/clasament.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <main>
        <h1>Clasament</h1>
        <p class="subtitlu">Cei mai activi utilizatori</p>

        <table class="tabel-clasament">
            <thead>
                <tr>
                    <th>Poziție</th>
                    <th>Utilizator</th>
                    <th>Lecții completate</th>
                    <th>Puncte</th>
                </tr>
            </thead>
            <tbody>
                <?php $pozitie = 1; foreach ($rezultat as $row): ?>
                <tr class="<?= ($user_id && $row['username'] === $_SESSION['username']) ? 'rand-curent' : '' ?>">
                    <td class="pozitie">
                        <?php if($pozitie === 1): ?>
                            <span class="medalie aur">1</span>
                        <?php elseif($pozitie === 2): ?>
                            <span class="medalie argint">2</span>
                        <?php elseif($pozitie === 3): ?>
                            <span class="medalie bronz">3</span>
                        <?php else: ?>
                            <?= $pozitie ?>
                        <?php endif; ?>
                    </td>
                    <td class="utilizator">
                        <?php if($row['poza_profil']): ?>
                            <img src="<?= htmlspecialchars($row['poza_profil']) ?>" alt="poza" class="poza-mica">
                        <?php else: ?>
                            <div class="poza-mica-placeholder"><?= strtoupper(substr($row['username'], 0, 1)) ?></div>
                        <?php endif; ?>
                        <?= htmlspecialchars($row['username']) ?>
                    </td>
                    <td class="puncte"><?= $row['puncte'] ?></td>
                    <td><?= $row['lectii_completate'] ?></td>
                </tr>
                <?php $pozitie++; endforeach; ?>
            </tbody>
        </table>

        <a href="rss.php" class="rss-link">Abonare RSS</a>
    </main>
</body>
</html>