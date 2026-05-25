<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează lecție - GaT</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/global.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_lesson.css">
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/lectie.css">
</head>
<body>
    <header>
        <nav>
            <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>
            <a href="/Proiect-Tehnologii-Web/#categorii">Lecții</a>
            <a href="/Proiect-Tehnologii-Web/gradina">Grădina mea</a>
            <a href="/Proiect-Tehnologii-Web/clasament">Clasament</a>
            <a href="/Proiect-Tehnologii-Web/profil">Contul meu: {{username}}</a>
        </nav>
    </header>

    <main>
    <div class="editor-layout">
        <div class="formular">
            <h2>{{titlu_pagina}}</h2>

            <span style="display:{{display_eroare}}; color:red;">{{eroare}}</span>

            <form method="POST" action="{{action_url}}" autocomplete="off" id="formLectie" enctype="multipart/form-data">

                <input type="text" name="title" id="title" placeholder="Titlu lecție"
                    value="{{titlu_val}}">

                <input type="text" name="descriere" id="descriere" placeholder="Descriere scurtă"
                    value="{{descriere_val}}">

                <!-- selecteaza categoria lectiei -->
                <label>Categorie</label>
                <select name="tag" id="tag">
                    {{#foreach categorii}}<option value="{{id}}" {{selected}}>{{nume}}</option>{{/foreach}}
                </select>

                <!-- selecteaza dificultatea lectiei -->
                <label>Dificultate</label>
                <select name="difficulty" id="difficulty">
                    {{#foreach dificultate}}<option value="{{valoare}}" {{selected}}>{{valoare}}</option>{{/foreach}}
                </select>

                <!-- campuri dinamice generate de javascript -->
                <div id="fields-container"></div>

                <div class="buttons">
                    <button type="button" onclick="adaugaParagraf()">Adaugă paragraf</button>
                    <button type="button" onclick="adaugaImagine()">Adaugă imagine</button>
                    <button type="button" onclick="adaugaSfat()">Adaugă sfat</button>
                    <button type="button" onclick="adaugaSectiune2Col()">Adaugă secțiune cu 2 coloane</button>
                </div>

                <label>Momentul propice</label>
                <input type="text" name="moment_propice" id="moment_propice" placeholder="ex: Februarie - Martie"
                    value="{{moment_propice_val}}">

                <label>Imagine banner</label>
                <div class="image_field" id="banner_field">
                    <input type="file" name="imagine_banner" accept="image/*">
                    <input type="hidden" name="banner_existent" value="{{banner_existent}}">
                </div>

                <button type="submit" name="actiune" value="draft">Salvează ca draft</button>
                <button type="submit" name="actiune" value="publicata">Publică lecția</button>
            </form>
        </div>

        <div class="preview" id="preview">
            <h2>Preview</h2>
            <div id="preview-continut">
                <p class="preview-placeholder">Începe să scrii pentru a vedea preview-ul...</p>
            </div>
        </div>
    </div>
    </main>

    <!-- datele campurilor existente pentru restaurare in javascript -->
    <script>
        const campuriSalvate = {{{campuri_json}}};
    </script>
    <footer>
        <p>© 2026 <a href="/Proiect-Tehnologii-Web/">Gardening Tutor</a>. Toate drepturile rezervate.</p>
    </footer>
    <script src="/Proiect-Tehnologii-Web/javascripts/global.js"></script>
    <script src="/Proiect-Tehnologii-Web/javascripts/create_lesson.js"></script>
</body>
</html>


