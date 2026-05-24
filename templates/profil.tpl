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
    <header>
        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            <a href="/Proiect-Tehnologii-Web/profil" id="nav-username">Contul meu: {{username}}</a>
        </nav>
    </header>

    <main>

        <div class="profil-layout">

            <div class="profil-stanga">
                {{#if poza_src}}<img src="/Proiect-Tehnologii-Web/{{poza_src}}" alt="Poza profil" class="poza-profil" id="img-profil">{{else}}<div class="poza-placeholder" id="img-profil">{{poza_initiala}}</div>{{/if}}
                <p class="profil-nume" id="display-profil-nume">{{username}}</p>
                <span class="badge">{{badge}}</span>

                <div class="profil-butoane">
                    <button onclick="arataFormular()" class="btn-actiune">Modifică profilul</button>
                    <a href="/Proiect-Tehnologii-Web/gradina" class="btn-actiune">Grădina mea</a>
                    <a href="/Proiect-Tehnologii-Web/rss" class="btn-actiune">Abonare RSS</a>
                    {{#if is_admin}}
                    <a href="/Proiect-Tehnologii-Web/admin-panel" class="btn-actiune">Panou de administrare</a>
                    <a href="/Proiect-Tehnologii-Web/drafts" class="btn-actiune">Drafturi</a>
                    {{#if is_super_admin}}<a href="/Proiect-Tehnologii-Web/admin-panel" class="btn-actiune">Gestionare admini</a>{{/if}}
                    {{/if}}
                    <a href="/Proiect-Tehnologii-Web/logout" class="btn-actiune btn-logout">Ieșire din cont</a>
                </div>
            </div>

            <div class="profil-dreapta">

                <div id="profil-date">
                    <div class="profil-sectiune">
                        <div class="info-rand">
                            <span class="info-label">Username</span>
                            <span class="info-val" id="display-username"></span>
                        </div>
                        <div class="info-rand">
                            <span class="info-label">Email</span>
                            <span class="info-val" id="display-email"></span>
                        </div>
                        <div class="info-rand">
                            <span class="info-label">Membru din</span>
                            <span class="info-val" id="display-luna"></span>
                        </div>
                    </div>
                    <div id="statistici-container"></div>
                    <div id="activitate-container"></div>
                    <div id="progres-container"></div>
                </div>

                <div id="profil-form" class="ascuns">
                    <h2>Modifică profilul</h2>
                    <div id="mesaj-profil"></div>

                    <p class="form-sectiune">Poză profil</p>
                    <form id="form-poza" method="POST">
                        <input type="file" name="poza_profil" accept="image/*">
                        <button type="submit">Schimbă poza</button>
                    </form>

                    <p class="form-sectiune">Informații cont</p>
                    <form id="form-info" method="POST">
                        <label>Username</label>
                        <input type="text" name="username" value="{{username_val}}">
                        <label>Email</label>
                        <input type="text" name="email" value="{{email_val}}">
                        <button type="submit">Salvează</button>
                    </form>

                    <p class="form-sectiune">Schimbă parola</p>
                    <form id="form-parola" method="POST">
                        <label>Parolă veche</label>
                        <input type="password" name="parola_veche">
                        <label>Parolă nouă</label>
                        <input type="password" name="parola_noua">
                        <label>Confirmă parola nouă</label>
                        <input type="password" name="parola_confirmare">
                        <button type="submit">Schimbă parola</button>
                    </form>

                    <div class="form-footer">
                        <button type="button" class="btn-anuleaza" onclick="ascundeFormular()">← Înapoi</button>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/profil.js"></script>
</body>
</html>
