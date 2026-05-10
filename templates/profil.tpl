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
    <nav>
        <a href="/Proiect-Tehnologii-Web/index.php">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/index.php#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina.php">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament.php">Clasament</a>
        {{nav_user}}
    </nav>

    <main>
        {{mesaje}}

        <div class="profil-layout">

            <!-- coloana stanga: poza, nume, butoane -->
            <div class="profil-stanga">
                {{poza}}
                <p class="profil-nume">{{username}}</p>
                <span class="badge">{{badge}}</span>

                <div class="profil-butoane">
                    <button onclick="arataFormular()" class="btn-actiune">Modifică profilul</button>
                    {{buton_gradina}}
                    <a href="/Proiect-Tehnologii-Web/rss.php" class="btn-actiune">Abonare RSS</a>
                    {{butoane_admin}}
                    <a href="/Proiect-Tehnologii-Web/logout.php" class="btn-actiune btn-logout">Ieșire din cont</a>
                </div>
            </div>

            <!-- coloana dreapta: info, statistici, formular -->
            <div class="profil-dreapta">

                <div id="profil-date">
                    <!-- informatii cont -->
                    <div class="profil-sectiune">
                        <div class="info-rand">
                            <span class="info-label">Username</span>
                            <span class="info-val">{{username}}</span>
                        </div>
                        <div class="info-rand">
                            <span class="info-label">Email</span>
                            <span class="info-val">{{email}}</span>
                        </div>
                        <div class="info-rand">
                            <span class="info-label">Membru din</span>
                            <span class="info-val">{{luna}}</span>
                        </div>
                    </div>

                    {{statistici}}
                    {{activitate}}
                    {{progres}}
                </div>

                <!-- formular modificare profil ascuns initial -->
                <div id="profil-form" class="ascuns">
                    <h2>Modifică profilul</h2>
                    <p class="form-subtitlu">Lasă gol ce nu vrei să schimbi</p>
                    <form method="POST" enctype="multipart/form-data">
                        <label>Poză profil</label>
                        <input type="file" name="poza_profil" accept="image/*">

                        <label>Username</label>
                        <input type="text" name="username" value="{{username_val}}">

                        <label>Email</label>
                        <input type="text" name="email" value="{{email_val}}">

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

