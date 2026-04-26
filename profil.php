<?php require_once __DIR__ . '/includes/logic/profil_logic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Contul meu</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/profil.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <main>
        <div class="profil-card">

            <?php if($eroare): ?>
                <div class="eroare"><?= htmlspecialchars($eroare) ?></div>
            <?php endif; ?>
            <?php if($succes): ?>
                <div class="succes"><?= htmlspecialchars($succes) ?></div>
            <?php endif; ?>

            <!-- datele profilului -->
            <div id="profil-date">
                <div class="profil-header">
                    <div class="poza-container">
                        <?php if($user['poza_profil']): ?>
                            <img src="<?= htmlspecialchars($user['poza_profil']) ?>" alt="Poza profil" class="poza-profil">
                        <?php else: ?>
                            <div class="poza-placeholder"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="profil-info">
                        <h1><?= htmlspecialchars($user['username']) ?></h1>
                        <p><?= htmlspecialchars($user['email']) ?></p>
                        <span class="badge"><?= $isAdmin ? 'Admin' : 'Utilizator' ?></span>
                    </div>
                    <?php if(!$isAdmin): ?>
                    <div class="puncte">
                        <p>Puncte</p>
                        <span><?= $user['puncte'] ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="profil-actiuni">
                    <button onclick="arataFormular()">Modifică profilul</button>
                    <a href="gradina.php">Grădina mea</a>
                    <a href="rss.php">Abonare RSS</a>
                    <?php if($isAdmin): ?>
                        <a href="create_lesson.php">Panou de administrare</a>
                        <a href="drafts.php">Drafturi</a>
                    <?php endif; ?>
                    <a href="logout.php" class="logout">Ieșire din cont</a>
                </div>
            </div>

            <!-- formular modificare -->
            <div id="profil-form" class="ascuns">
                <h2>Modifică profilul</h2>
                <form method="POST" enctype="multipart/form-data">
                    <label>Poză profil</label>
                    <input type="file" name="poza_profil" accept="image/*">

                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>">

                    <label>Email</label>
                    <input type="text" name="email" value="<?= htmlspecialchars($user['email']) ?>">

                    <label>Parolă nouă</label>
                    <input type="password" name="parola_noua">

                    <label>Confirmă parola nouă</label>
                    <input type="password" name="parola_confirmare">

                    <div class="form-butoane">
                        <button type="submit">Salvează modificările</button>
                        <button type="button" onclick="ascundeFormular()">Anulează</button>
                    </div>
                </form>
            </div>

        </div>
    </main>

    <script src="/Proiect-Tehnologii-Web/javascripts/profil.js"></script>
</body>
</html>