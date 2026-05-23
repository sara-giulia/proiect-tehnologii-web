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
        <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
        <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
        <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
        <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
        <a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>
    </nav>

    <main>
        {{#if eroare}}<div class="eroare">{{eroare}}</div>{{/if}}
        {{#if succes}}<div class="succes">{{succes}}</div>{{/if}}

        <div class="profil-layout">

            <div class="profil-stanga">
                {{#if poza_src}}<img src="/Proiect-Tehnologii-Web/{{poza_src}}" alt="Poza profil" class="poza-profil">{{else}}<div class="poza-placeholder">{{poza_initiala}}</div>{{/if}}
                <p class="profil-nume">{{username}}</p>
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

                    {{#if show_statistici}}
                    <div class="statistici-grid">
                        {{#foreach statistici_items}}
                        <div class="stat-card">
                            <div class="stat-numar">{{numar}}</div>
                            <div class="stat-label">{{label}}</div>
                        </div>
                        {{/foreach}}
                    </div>
                    {{/if}}

                    {{#if show_activitate}}
                    <div class="profil-sectiune">
                        <h3 class="sectiune-titlu">Activitate recentă</h3>
                        {{#foreach activitate_items}}
                        <div class="activitate-rand">
                            <a href="/Proiect-Tehnologii-Web/lectie/{{slug}}" class="activitate-lectie">{{titlu}}</a>
                            <span class="activitate-data">{{data}}</span>
                        </div>
                        {{/foreach}}
                    </div>
                    {{/if}}

                    {{#if show_progres}}
                    <div class="profil-sectiune">
                        <h3 class="sectiune-titlu">Progres pe categorii</h3>
                        {{#foreach progres_items}}
                        <div class="categorie-progres">
                            <div class="categorie-info">
                                <span class="categorie-nume">{{nume}}</span>
                                <span class="categorie-cifre">{{lectii_completate}}/{{total_lectii}}</span>
                            </div>
                            <div class="progress-bar-container">
                                <div class="progress-bar" style="width: {{procent}}%"></div>
                            </div>
                        </div>
                        {{/foreach}}
                    </div>
                    {{/if}}
                </div>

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
