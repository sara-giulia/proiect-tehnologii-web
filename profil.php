<?php require_once __DIR__ . '/includes/logic/profil_logic.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GaT - Contul meu</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/profil.css">
</head>
<body>
    <?php require_once 'includes/nav.php'; ?>

    <main>
        <?php if($eroare): ?>
            <div class="eroare"><?= htmlspecialchars($eroare) ?></div>
        <?php endif; ?>
        <?php if($succes): ?>
            <div class="succes"><?= htmlspecialchars($succes) ?></div>
        <?php endif; ?>

        <div class="profil-layout">

            <!-- coloana stanga: poza nume butoane -->
            <div class="profil-stanga">
                <div class="poza-container">
                    <?php if($user['poza_profil']): ?>
                        <img src="<?= htmlspecialchars($user['poza_profil']) ?>" alt="Poza profil" class="poza-profil">
                    <?php else: ?>
                        <div class="poza-placeholder"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
                    <?php endif; ?>
                </div>

                <p class="profil-nume"><?= htmlspecialchars($user['username']) ?></p>
                <span class="badge"><?= $isAdmin ? 'Admin' : 'Utilizator' ?></span>

                <div class="profil-butoane">
                    <button onclick="arataFormular()" class="btn-actiune">Modifică profilul</button>
                    <a href="gradina.php" class="btn-actiune">Grădina mea</a>
                    <a href="rss.php" class="btn-actiune">Abonare RSS</a>
                    <?php if($isAdmin): ?>
                        <a href="create_lesson.php" class="btn-actiune">Panou de administrare</a>
                        <a href="drafts.php" class="btn-actiune">Drafturi</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-actiune btn-logout">Ieșire din cont</a>
                </div>
            </div>

            <!-- coloana dreapta: info si statistici -->
            <div class="profil-dreapta">

                <!-- informatii cont -->
                <div class="profil-sectiune">
                    <div class="info-rand">
                        <span class="info-label">Username</span>
                        <span class="info-val"><?= htmlspecialchars($user['username']) ?></span>
                    </div>
                    <div class="info-rand">
                        <span class="info-label">Email</span>
                        <span class="info-val"><?= htmlspecialchars($user['email']) ?></span>
                    </div>
                    <div class="info-rand">
                        <span class="info-label">Membru din</span>
                        <span class="info-val"><?= $luna ?></span>
                    </div>
                </div>

                <!-- statistici, activitate si progres doar pentru utilizatori normali -->
                <?php if(!$isAdmin): ?>

                    <div class="statistici-grid">
                        <div class="stat-card">
                            <div class="stat-numar"><?= $user['puncte'] ?></div>
                            <div class="stat-label">puncte totale</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-numar"><?= $lectii_completate ?></div>
                            <div class="stat-label">lecții completate</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-numar"><?= $plante_castigate ?></div>
                            <div class="stat-label">plante câștigate</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-numar">#<?= $pozitie ?></div>
                            <div class="stat-label">poziție clasament</div>
                        </div>
                    </div>

                    <!-- activitate recenta -->
                    <?php if(!empty($activitate)): ?>
                    <div class="profil-sectiune">
                        <h3 class="sectiune-titlu">Activitate recentă</h3>
                        <?php foreach($activitate as $act): ?>
                            <div class="activitate-rand">
                                <a href="lectie.php?id=<?= $act['id'] ?>" class="activitate-lectie">
                                    <?= htmlspecialchars($act['titlu']) ?>
                                </a>
                                <span class="activitate-data">
                                    <?= (new DateTime($act['data_ultima_actualizare']))->format('d/m/Y') ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- progres pe categorii -->
                    <div class="profil-sectiune">
                        <h3 class="sectiune-titlu">Progres pe categorii</h3>
                        <?php foreach($progres_categorii as $cat): ?>
                            <div class="categorie-progres">
                                <div class="categorie-info">
                                    <span class="categorie-nume"><?= htmlspecialchars($cat['nume']) ?></span>
                                    <span class="categorie-cifre"><?= $cat['lectii_completate'] ?>/<?= $cat['total_lectii'] ?></span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar" style="width: <?= $cat['total_lectii'] > 0 ? round(($cat['lectii_completate'] / $cat['total_lectii']) * 100) : 0 ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

                <!-- formular modificare profil (ascuns initial) -->
                <div id="profil-form" class="ascuns profil-sectiune">
                    <h2>Modifică profilul</h2>
                    <p class="form-subtitlu">Lasă gol ce nu vrei să schimbi</p>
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

                <!-- formular modificare profil (ascuns initial) -->
                <div id="profil-form" class="ascuns profil-sectiune">
                    <h2>Modifică profilul</h2>
                    <h2>Lasă gol ce nu vrei să schimbi</h2>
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
        </div>
    </main>

    <script src="/Proiect-Tehnologii-Web/javascripts/profil.js"></script>
</body>
</html>