# GaT - Gardening Tutor

GaT este o aplicatie Web educationala pentru invatarea interactiva a conceptelor si activitatilor specifice gradinaritului. Aplicatia organizeaza lectii pe categorii, ofera explicatii, sfaturi practice si recomandari de sezon, testeaza cunostintele utilizatorilor si monitorizeaza progresul individual. Utilizatorii activi sunt evidentiati intr-un clasament disponibil si ca flux RSS.

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## Cuprins

- [Despre proiect](#despre-proiect)
- [Tehnologii](#tehnologii)
- [Functionalitati](#functionalitati)
- [Instalare si rulare](#instalare-si-rulare)
- [Utilizare](#utilizare)
- [Referinta API](#referinta-api)
- [Roluri si drepturi](#roluri-si-drepturi)
- [Specificatia cerintelor software](#specificatia-cerintelor-software)
- [Design responsiv](#design-responsiv)
- [Masuri de securitate](#masuri-de-securitate)
- [Import si export date](#import-si-export-date)
- [Structura proiectului](#structura-proiectului)
- [Model de date](#model-de-date)
- [Directii viitoare](#directii-viitoare)
- [Licenta](#licenta)
- [Autori](#autori)

## Despre proiect

Proiectul raspunde temei "Gardening Tutor": o platforma care ajuta utilizatorii sa invete cand si cum se realizeaza activitati precum semanarea, irigarea, ingrijirea plantelor, pregatirea solului si folosirea uneltelor.

Aplicatia pune accent pe:

- continut educational structurat pe categorii si niveluri de dificultate;
- lectii cu semnificatie, context de utilizare, sfaturi practice si moment propice;
- teste asociate lectiilor, cu punctaj, limita de timp si rezultat final;
- progres salvat per utilizator si lectie;
- clasament al utilizatorilor in functie de puncte;
- flux RSS pentru clasament, expus prin serviciu Web;
- modul de administrare pentru continut, utilizatori si roluri.

### Resurse vizuale

Resursele vizuale principale se afla in directorul `images/`:

- `images/index/banner.png` - imagine de prezentare pentru pagina principala;
- `images/categorii/` - imagini pentru categoriile de invatare;
- `images/index/` - pictograme si imagini pentru sectiunile principale.

### Categorii

Aplicatia include urmatoarele categorii initiale:

- Semanat
- Irigare
- Ingrijire
- Sol si ingrasaminte
- Unelte

## Tehnologii

### Backend

| Componenta | Tehnologie | Versiune |
|---|---|---|
| Limbaj server | PHP | 8.x |
| Web server | Apache (cu `mod_rewrite`) | — |
| Baza de date | MySQL / MariaDB | 8.x / 10.x |
| Driver BD | PDO cu `pdo_mysql` | — |
| Autentificare | JWT HMAC (`firebase/php-jwt`) | ^7.0 |
| Hash parole | bcrypt prin `password_hash` (PHP nativ) | — |
| RSS | `XMLWriter` (extensie PHP) | — |
| Export CSV | `fputcsv` (PHP nativ) | — |
| Autoloading | implementare proprie (`includes/config/Autoload.php`) | — |
| Manager dependinte | Composer | — |
| Mediu local | XAMPP (Apache + MySQL + PHP) | — |

Nu este utilizat niciun framework PHP (fara Laravel, Symfony, Slim sau similar). Routerul (`router.php`), clasa de baza `Controller`, autoload-ul si helper-ul JWT sunt implementate integral in cod propriu.

### Frontend

| Componenta | Tehnologie |
|---|---|
| Marcare | HTML5 semantic (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`) |
| Stilizare | CSS3 cu Flexbox, Grid si `@media` queries |
| Scripting | Vanilla JavaScript ES6+ (Fetch API, async/await) |

Nu este utilizat niciun framework sau biblioteca JavaScript (fara jQuery, React, Vue sau similar). Nu este utilizat Bootstrap sau alt framework CSS.

### Arhitectura

- MVC manual: `controllers/`, `models/`, `views/`, `templates/`
- Rutare bazata pe segmente URL in `router.php`
- Servicii Web JSON sub prefixul `/api/`
- Flux RSS 2.0 sub `/rss` si `/api/rss/clasament`

## Functionalitati

- Autentificare si inregistrare utilizatori.
- Sesiune prin token JWT salvat in cookie `HttpOnly`.
- Lectii publicate, organizate pe categorii si accesibile prin URL-uri curate.
- Continut de lectie compus din paragrafe, imagini, sfaturi practice si sectiuni pe doua coloane.
- Niveluri de dificultate: Incepator, Intermediar, Avansat.
- Recomandari de moment propice pentru activitati de gradinarit.
- Teste cu intrebari, optiuni, punctaj maxim/minim, limita de timp si rezultat final.
- Monitorizarea progresului per utilizator si lectie.
- Comentarii pe pagina fiecarei lectii, cu adaugare pentru utilizatori autentificati si stergere pentru administratori.
- Profil utilizator cu actualizare de date, parola si poza.
- "Gradina" utilizatorului, folosita pentru sumarizarea progresului personal.
- Clasament al utilizatorilor dupa punctaj.
- Flux RSS pentru topul utilizatorilor, disponibil prin `/rss` si prin endpoint-ul `/api/rss/clasament`.
- Panou de administrare pentru lectii, teste, utilizatori, utilizatori banati, administratori si ranguri.
- Gestionare draft-uri pentru continut educational.
- API JSON pentru resursele principale ale aplicatiei.
- Pagina de ajutor bazata pe continut din `data/help.txt`.
- Export clasament in format **CSV** si **JSON** descarcabile direct din pagina `/clasament`.

## Instalare si rulare

### Cerinte preliminare

- PHP 8.x
- Apache cu `mod_rewrite` activ
- MySQL sau MariaDB
- Composer
- XAMPP, WAMP sau o configuratie echivalenta

Proiectul detecteaza automat path-ul de instalare, deci ruleaza in orice subfolder din `htdocs/`. Exemplul standard din ghid:

```text
http://localhost/Proiect-Tehnologii-Web/
```

### Instalare

1. Cloneaza sau copiaza proiectul intr-un subfolder al serverului local (numele e la alegere):

```bash
C:\xampp\htdocs\Proiect-Tehnologii-Web
```

2. Instaleaza dependintele PHP:

```bash
cd util
composer install
```

3. Creeaza baza de date:

```sql
CREATE DATABASE gat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Importa schemele si datele initiale:

```text
bd/user.sql
bd/lesson.sql
bd/test.sql
bd/populate.sql
```

5. Verifica datele de conectare in `bd/db.config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gat');
define('DB_USER', 'root');
define('DB_PASS', '');
```

6. Creeaza configuratia pentru cheia JWT pornind de la exemplul:

```text
includes/config/secrets.example.php
```

### Rulare locala

Porneste Apache si MySQL din XAMPP, apoi acceseaza:

```text
http://localhost/Proiect-Tehnologii-Web/
```

Rutele sunt gestionate de `.htaccess` si `router.php`, deci accesarea directa a paginilor se face prin URL-uri curate precum:

```text
/lectii
/categorie/semanat
/lectie/cum-sa-semeni-rosii
/clasament
/rss
```

### Date initiale

Fisierul `bd/populate.sql` adauga utilizatori, categorii, lectii, teste si progres demonstrativ. Exista un utilizator administrator initial:

```text
username: admin
email: admin@gmail.com
```

Parola este salvata ca hash in baza de date si trebuie cunoscuta din setul de test al echipei sau resetata local.

## Utilizare

### Vizitator neautentificat

Un vizitator poate accesa zona publica fara cont:

- **Pagina principala** (`/`) — prezentare categorii si lectii recente.
- **Lista lectiilor** (`/lectii`) — toate lectiile publicate, cu filtru pe categorie si dificultate.
- **Lectie individuala** (`/lectie/{slug}`) — continutul complet al unei lectii.
- **Clasament** (`/clasament`) — topul utilizatorilor cu butoane de export CSV/JSON.
- **Flux RSS** (`/rss`) — sindicare a top 10 utilizatori.
- **Ajutor** (`/help`) — pagina de orientare.

### Utilizator autentificat

Dupa autentificare la `/login`, utilizatorul obisnuit poate in plus:

- **Sa parcurga teste** (`/test/{id}`) — pornire test cu timp limita, raspuns la intrebari, calculare scor.
- **Sa vada rezultatul** (`/test-result/{id}`) — scor, intrebari corecte/gresite, premiu.
- **Sa-si vada progresul** (`/profil`) — lectii finalizate, scor cumulat.
- **Gradina personala** (`/gradina`) — vizualizare grafica a lectiilor finalizate.
- **Sa-si editeze profilul** — username, email, poza, schimbare parola.

**Flux tipic de invatare:**

1. Utilizatorul isi creeaza cont sau se autentifica.
2. Alege o categorie (de ex. `Semanat`, `Irigare`).
3. Parcurge lectia si citeste sfaturile practice.
4. Porneste testul asociat lectiei.
5. La final primeste scorul, iar progresul si punctele sunt actualizate.
6. Punctele determina pozitia in clasament.

### Creator de lectii (admin rank 1)

- **Creare lectie** (`/create-lesson`) — formular cu titlu, descriere, dificultate, moment propice, categorie si campuri modulare (text, imagine, sfat practic, sectiune pe 2 coloane).
- **Creare test** (`/create-test` sau `/create-test/{id_lectie}`) — adaugare intrebari, optiuni, imagini asociate intrebarilor, premiu, timp limita, punctaj maxim/minim, cu preview live si import de structura din CSV/JSON.
- **Draft-uri** (`/admin-panel#drafts`) — vizualizare si publicare a lectiilor in lucru; testele pot fi asociate si draft-urilor, iar dupa salvarea unui test pentru o ciorna utilizatorul este intors in panoul de draft-uri.

### Administrator (rank 2)

Acceseaza panoul `/admin-panel` si poate:

- Gestiona lectiile (vizualizare, stergere).
- Gestiona testele (vizualizare, stergere).
- Bana/debana utilizatori normali.
- Gestiona administratori de rang inferior, fara a putea modifica ranguri egale sau superioare.

### Administrator cu drepturi maxime (rank 3)

Toate drepturile de admin rank 2 plus:

- Gestionarea administratorilor de rang inferior (promovare, retrogradare, eliminare).

## Roluri si drepturi

| Rol | Drepturi |
|---|---|
| **Vizitator anonim** | Vizualizare lectii publice, categorii, clasament, RSS, pagina de ajutor |
| **Utilizator autentificat** | Toate drepturile vizitatorului + teste, progres, profil personal, gradina |
| **Creator lectii (admin rank 1)** | Toate drepturile utilizatorului + creare/editare lectii si teste, draft-uri |
| **Administrator (admin rank 2)** | Toate drepturile creatorului + gestionare utilizatori (ban/unban), stergere continut, administratori inferiori |
| **Admin max (admin rank 3)** | Toate drepturile + gestionare administratori de rang inferior |

## Referinta API

Endpoint-urile principale sunt expuse sub prefixul `/api`. Majoritatea raspunsurilor sunt JSON; serviciul Web pentru RSS raspunde in format XML/RSS, iar exporturile pentru clasament raspund cu `text/csv` sau `application/json`. Endpoint-urile marcate [AUTH] necesita un cookie de sesiune valid; cele marcate [ADMIN] necesita rol de administrator.

### Autentificare

| Metoda | Endpoint | Descriere |
|---|---|---|
| POST | `/api/auth/register` | Inregistrare cont nou (`username`, `email`, `parola`) |
| POST | `/api/auth/login` | Autentificare; raspuns: cookie `HttpOnly` cu JWT |
| POST | `/api/auth/logout` | Deconectare (sterge cookie-ul) |

### Resurse publice de invatare

| Metoda | Endpoint | Descriere |
|---|---|---|
| GET | `/api/categorii` | Lista tuturor categoriilor |
| GET | `/api/categorii/{slug}` | Detalii categorie + lectii |
| GET | `/api/lectii` | Lista lectiilor publicate |
| GET | `/api/lectii?categorie={slug}&dificultate={nivel}` | Lectii filtrate dupa categorie si dificultate |
| GET | `/api/lectii/{slug}` | Detalii lectie cu campuri |
| GET | `/api/categorie/{slug}` | Alias pentru categorie individuala |
| GET | `/api/lectie/{slug}` | Alias pentru lectie individuala |

### Comentarii lectii

| Metoda | Endpoint | Descriere |
|---|---|---|
| GET | `/api/comentarii/{id_lectie}` | Lista comentariilor pentru lectie; include informatii despre utilizatorul curent |
| POST | `/api/comentarii/{id_lectie}` | Adaugare comentariu pentru lectie [AUTH] |
| DELETE | `/api/comentarii/{id_comentariu}` | Stergere comentariu [ADMIN] |

### Teste si progres [AUTH]

| Metoda | Endpoint | Descriere |
|---|---|---|
| GET | `/api/test/{id}/start` | Pornire incercare de test (creaza `test_attempt`) |
| POST | `/api/test-attempt/{id}/submit` | Submit raspunsuri; calculeaza scor si progres |
| GET | `/api/test-attempt/{id}` | Date JSON pentru rezultatul final al unei incercari |
| GET | `/api/gradina` | Date pentru gradina personala (lectii finalizate) |
| GET | `/api/profil` | Date profil utilizator |
| PUT | `/api/profil` | Actualizare username/email |
| PUT | `/api/profil/parola` | Schimbare parola (verifica parola veche) |
| POST | `/api/profil/photo` | Upload poza de profil |

### Creare continut [ADMIN]

| Metoda | Endpoint | Descriere |
|---|---|---|
| GET | `/api/create-test/load` | Endpoint auxiliar/deprecated pentru incarcarea datelor de creare test |
| POST | `/api/create-test/preview` | Preview live pentru formularul de creare test |
| POST | `/api/create-test/save` | Salvare test; raspunsul include URL-ul de redirect potrivit pentru lectie publicata sau draft |
| GET | `/api/create-lesson/load` | Endpoint auxiliar pentru formularul de creare lectie |
| POST | `/api/create-lesson/preview` | Preview live pentru formularul de creare lectie |
| POST | `/api/create-lesson/save` | Salvare lectie noua |
| POST | `/api/create-lesson/save/{id}` | Salvare modificari pentru lectie existenta |

### Clasament, export si RSS

| Metoda | Endpoint | Descriere |
|---|---|---|
| GET | `/api/clasament?limit={n}` | Top utilizatori (JSON, `n` max 50) |
| GET | `/api/clasament/exportCSV` | **Export clasament in format CSV** (descarcare) |
| GET | `/api/clasament/exportJSON` | **Export clasament in format JSON** (descarcare) |
| GET | `/api/rss/clasament` | Flux RSS 2.0 cu top 10 utilizatori |
| GET | `/api/rss/clasament/{count}` | Flux RSS parametrizat (numar elemente) |
| GET | `/rss` | Alias direct pentru fluxul RSS |

### Administrare [ADMIN]

Toate endpoint-urile cer rol de administrator (rank ≥ 1). Endpoint-urile pentru gestionarea utilizatorilor cer rank ≥ 2, iar cele pentru modificarea altor administratori cer rang superior celui modificat. Verificarea exacta se face in metodele din `AdminPanelController.php`.

| Metoda | Endpoint | Descriere |
|---|---|---|
| GET | `/api/admin-panel/me` | Informatii cont admin curent (rank) |
| GET | `/api/admin-panel/lessons` | Lectiile create de admin-ul curent |
| GET | `/api/admin-panel/lessons/other` | Lectii ale altor autori |
| GET | `/api/admin-panel/drafts` | Lista draft-uri |
| GET | `/api/admin-panel/users` | Lista utilizatori normali |
| GET | `/api/admin-panel/users/banned` | Lista utilizatori banati |
| GET | `/api/admin-panel/admins` | Lista tuturor administratorilor |
| GET | `/api/admin-panel/admins/inferior` | Admini de rang inferior celui curent |
| PATCH | `/api/admin-panel/admins/rank` | Modificare rang admin |
| PATCH | `/api/admin-panel/admins/remove` | Eliminare administrator |
| PATCH | `/api/admin-panel/users/ban` | Banare utilizator |
| PATCH | `/api/admin-panel/users/unban` | Debanare utilizator |
| DELETE | `/api/admin-panel/lessons` | Stergere lectie |
| DELETE | `/api/admin-panel/tests` | Stergere test |

## Specificatia cerintelor software

> **Raport complet:** Specificarea detaliata a cerintelor in format **Scholarly HTML** (conform machetei IEEE SRS) este disponibila la [`documentatie/requirements.html`](documentatie/requirements.html). Documentul HTML respecta principiile W3C Scholarly HTML (semantica bruta, fara stiluri inline, identificatori unici pentru ancore) si poate fi accesat dupa instalare prin URL-ul curat `<path-instalare>/documentatie/requirements` (ex: `/Proiect-Tehnologii-Web/documentatie/requirements`). Varianta fizica se afla in `documentatie/requirements.html`, iar accesul direct la `.html` este normalizat de `.htaccess`.

Sectiunea de fata ofera o sinteza in format Markdown a aceluiasi document, urmand structura IEEE SRS.

### 1. Introducere

#### 1.1 Scop

Documentul descrie cerintele functionale si nefunctionale pentru GaT - Gardening Tutor, o aplicatie Web destinata invatarii interactive a gradinaritului.

#### 1.2 Conventii de documentare

- Cerintele functionale sunt marcate cu prefixul `FR`.
- Cerintele nefunctionale sunt marcate cu prefixul `NFR`.
- Rutele publice sunt scrise in format `/ruta`.
- Endpoint-urile API sunt scrise in format `METODA /api/resursa`.

#### 1.3 Public tinta

Documentul este destinat:

- studentilor care dezvolta proiectul;
- evaluatorilor disciplinei Tehnologii Web;
- testerilor care verifica functionalitatile;
- utilizatorilor tehnici care instaleaza aplicatia local.

#### 1.4 Domeniul produsului

GaT este o aplicatie Web de invatare, testare si monitorizare a progresului in domeniul gradinaritului. Produsul include continut educational, servicii Web, autentificare, administrare si flux RSS pentru clasament.

#### 1.5 Referinte

- Awesome README Template: <https://github.com/Louis3797/awesome-readme-template#readme>
- IEEE SRS Template: <https://github.com/rick4470/IEEE-SRS-Tempate#readme>
- Regulile proiectului TW: <https://edu.info.uaic.ro/web-technologies/web-projects.html>

### 2. Descriere generala

#### 2.1 Perspectiva produsului

GaT este o aplicatie Web autonoma, rulata pe server Apache/PHP si conectata la o baza de date SQL. Interfata browserului comunica asincron cu serverul prin servicii Web JSON pentru actiuni precum autentificare, testare, profil, clasament si administrare. Clasamentul este expus si printr-un serviciu Web RSS in format XML.

#### 2.2 Functiile produsului

- Afisarea categoriilor de gradinarit.
- Afisarea lectiilor publicate.
- Filtrarea lectiilor dupa categorie si dificultate.
- Afisarea continutului educational modular.
- Rularea testelor asociate lectiilor.
- Calcularea scorului si salvarea progresului.
- Afisarea profilului si a gradinii personale.
- Generarea clasamentului utilizatorilor.
- Generarea fluxului RSS pentru clasament.
- Exportul clasamentului in format CSV si JSON.
- Administrarea continutului si utilizatorilor.

#### 2.3 Clase de utilizatori si caracteristici

- Vizitator: poate consulta continut public si clasamentul.
- Utilizator autentificat: poate parcurge teste, salva progres, consulta profilul si gradina proprie.
- Creator de lectii: poate crea sau edita continut educational.
- Administrator: poate gestiona utilizatori, continut si teste.
- Administrator cu drepturi maxime: poate gestiona administratori de rang inferior.

#### 2.4 Mediu de operare

- Browser modern cu suport HTML, CSS si JavaScript.
- Server Apache cu rescriere URL activata.
- PHP 8.x.
- MySQL/MariaDB.
- Instalare locala recomandata prin XAMPP.

#### 2.5 Constrangeri de proiectare si implementare

- Nu se folosesc framework-uri Web client-side sau server-side.
- Arhitectura include servicii Web invocate asincron prin Ajax/Fetch.
- Interfata este construita in HTML si CSS.
- Persistenta datelor se face in SQL.
- Codul este modularizat in controllere, modele, view-uri si template-uri.
- Autentificarea foloseste JWT.
- Rutele curate depind de `.htaccess` si `mod_rewrite`.

#### 2.6 Documentatie pentru utilizatori

Utilizatorul are la dispozitie pagina `/help`, iar dezvoltatorii folosesc acest README pentru instalare, rulare si intelegerea arhitecturii.

#### 2.7 Ipoteze si dependinte

- Aplicatia detecteaza automat path-ul de instalare (din `$_SERVER['SCRIPT_NAME']` in PHP si din `<script src>` in JS), deci ruleaza in orice subfolder din `htdocs/` fara configurare aditionala.
- Extensiile PHP necesare pentru PDO/MySQL si XMLWriter sunt activate.
- Composer instaleaza dependinta `firebase/php-jwt`.
- Baza de date `gat` exista si contine tabelele importate din directorul `bd/`.

### 3. Cerinte pentru interfete externe

#### 3.1 Interfete utilizator

Aplicatia include interfete pentru:

- pagina principala;
- autentificare si inregistrare;
- lista de categorii si lectii;
- pagina de lectie;
- test si rezultat test;
- profil;
- gradina personala;
- clasament;
- panou de administrare;
- creare lectie;
- creare test;
- draft-uri in panoul de administrare;
- comentarii pe lectii;
- ajutor;
- eroare 404 si cont banat.

#### 3.2 Interfete hardware

Nu exista interfete hardware speciale. Aplicatia necesita doar un dispozitiv capabil sa ruleze un browser modern.

#### 3.3 Interfete software

- MySQL/MariaDB pentru stocarea datelor.
- Composer pentru dependinte PHP.
- Biblioteca `firebase/php-jwt` pentru generarea si verificarea token-urilor.
- XMLWriter pentru RSS.

#### 3.4 Interfete de comunicare

Clientul comunica cu serverul prin HTTP/HTTPS. Serviciile API folosesc metode HTTP standard: `GET`, `POST`, `PUT`, `PATCH`, `DELETE`, `OPTIONS`. Raspunsurile sunt in principal JSON, iar endpoint-ul RSS foloseste XML/RSS.

### 4. Functionalitati ale sistemului

#### FR1 - Autentificare

Sistemul permite inregistrarea, autentificarea si deconectarea utilizatorilor. Dupa autentificare, serverul genereaza un token JWT si il salveaza intr-un cookie `HttpOnly`.

#### FR2 - Managementul lectiilor

Sistemul permite afisarea lectiilor pe categorii, filtrarea dupa dificultate si accesarea lectiilor prin slug. Fiecare lectie poate contine paragrafe, imagini, sfaturi practice si continut structurat pe doua coloane.

#### FR3 - Invatare pe niveluri

Lectiile sunt marcate cu niveluri de dificultate: Incepator, Intermediar si Avansat.

#### FR4 - Testare interactiva

Sistemul permite pornirea unui test, trimiterea raspunsurilor si calcularea rezultatului. Testele includ punctaj maxim, punctaj minim, limita de timp si optiuni corecte.

Editorul de teste include preview live prin `/api/create-test/preview`, import de date din fisiere CSV/JSON si raspuns de salvare cu redirect calculat pe server. Daca testul este creat pentru o lectie publicata, redirectul merge catre pagina lectiei; daca este creat pentru o ciorna, redirectul revine la `/admin-panel#drafts`, deoarece drafturile nu sunt afisate in zona publica.

#### FR5 - Progres utilizator

Sistemul salveaza progresul pentru fiecare pereche utilizator-lectie, evitand duplicatele prin constrangere unica.

#### FR6 - Clasament

Sistemul calculeaza clasamentul utilizatorilor pe baza punctelor acumulate si il expune in interfata Web si prin API.

#### FR7 - RSS

Sistemul genereaza un flux RSS 2.0 pentru clasamentul celor mai sarguinciosi utilizatori. Fluxul este disponibil atat prin ruta `/rss`, cat si prin serviciul Web `/api/rss/clasament`, cu varianta parametrizata `/api/rss/clasament/{count}`.

#### FR8 - Administrare

Sistemul include un panou de administrare pentru lectii, teste, utilizatori, conturi banate si administratori.

#### FR9 - Profil utilizator

Utilizatorul autentificat poate vedea si actualiza datele personale, parola si poza de profil.

#### FR10 - Ajutor

Sistemul ofera o pagina de ajutor pentru orientarea utilizatorilor.

#### FR11 - Export date

Sistemul permite descarcarea clasamentului in formate deschise (CSV si JSON) direct din pagina `/clasament`, prin endpoint-urile `/api/clasament/exportCSV` si `/api/clasament/exportJSON`. Implementarea foloseste `fputcsv()` pentru CSV si `json_encode()` cu suport UTF-8 pentru JSON.

Aceste exporturi functioneaza ca endpoint-uri HTTP de export: returneaza date standardizate, descarcabile de browser sau consumabile de clienti externi, fara a depinde de randarea HTML a paginii.

### 5. Alte cerinte nefunctionale

#### 5.1 Cerinte de performanta

- Paginile trebuie sa incarce eficient resursele statice locale.
- Interogarile pentru liste, clasament si continut educational trebuie sa fie limitate si ordonate.
- API-ul de clasament permite limitarea numarului de rezultate pentru RSS.

#### 5.2 Cerinte de siguranta

- Stergerea datelor relationate foloseste chei straine cu reguli explicite `ON DELETE`.
- Continutul draft nu trebuie afisat ca lectie publica pana la publicare.

#### 5.3 Cerinte de securitate

- Parolele sunt stocate folosind `password_hash`.
- Autentificarea API foloseste JWT.
- Cookie-ul de autentificare este `HttpOnly` si `SameSite=Strict`.
- Interogarile folosesc parametri pentru reducerea riscului de SQL injection.
- Accesul la rutele administrative necesita autentificare si rol de administrator.
- Conturile banate sunt blocate la autentificare si acces API.

#### 5.4 Atribute de calitate software

- Modularitate prin separarea in controllere, modele, view-uri si template-uri.
- Mentenabilitate prin fisiere SQL dedicate pentru domenii de date.
- Extensibilitate prin adaugarea de noi categorii, lectii, teste si endpoint-uri API.
- Portabilitate in medii Apache/PHP/MySQL uzuale.
- Utilizabilitate prin URL-uri curate, navigatie pe categorii si pagini specializate.

#### 5.5 Reguli de domeniu

- Doar lectiile cu status `publicata` apar in zona publica.
- Progresul este unic pentru fiecare utilizator si lectie.
- Punctele utilizatorilor determina ordinea in clasament.
- Utilizatorii banati nu pot folosi contul in mod normal.
- Rangul adminului controleaza actiunile de management.

### 6. Alte cerinte

Conform cerintelor disciplinei Tehnologii Web, proiectul urmareste:

- implementare pe partea de server in PHP;
- lipsa framework-urilor Web;
- arhitectura bazata pe servicii Web, inclusiv endpoint-uri JSON si endpoint RSS;
- invocarea asincrona a API-urilor prin Ajax/Fetch;
- interfata HTML si CSS;
- persistenta in baza de date relationala;
- utilizarea template-urilor de prezentare;
- design responsiv;
- prevenirea atacurilor precum SQL injection si XSS;
- modul propriu de administrare;
- surse gestionate intr-un sistem de versionare.

Importul/exportul in formate deschise este sustinut prin: (a) serviciile Web JSON sub `/api/`, (b) exportul clasamentului in format CSV si JSON din pagina `/clasament`, (c) fluxul RSS 2.0 pentru topul utilizatorilor.

## Design responsiv

Aplicatia este responsive, cu suport pentru ecrane de la 320px pana la desktop larg.

- **33 de reguli `@media`** distribuite pe **18 fisiere CSS** din directorul `css/`.
- **Breakpoint-uri principale**:
  - `480px` — telefon
  - `768px` — tableta portret
  - `900px` — tableta landscape / desktop mic
  - `1200px` — desktop larg (folosit pentru pagina de preview test)
- Toate cele 17 template-uri de pagina din `templates/` includ tag-ul `<meta name="viewport" content="width=device-width, initial-scale=1.0">`.
- Layout-urile folosesc **Flexbox** si **CSS Grid**.
- Bara de navigatie se transforma in meniu hamburger pe ecrane mici prin clasa `nav.nav-open` definita in `css/global.css`.
- Imaginile sunt setate cu `max-width: 100%` pentru a nu depasi containerul.

## Import si export date

Aplicatia ofera export al clasamentului in formate deschise (CSV si JSON) si serializare RSS 2.0 a topului utilizatorilor. Aceasta functionalitate respecta cerinta din enunt privind generarea fluxului RSS si exportul de date in formate standard.

### Export clasament

Din pagina `/clasament`, doua butoane permit descarcarea topului complet al utilizatorilor prin servicii API dedicate:

| Format | URL | Tip MIME | Continut |
|---|---|---|---|
| CSV | `/api/clasament/exportCSV` | `text/csv; charset=utf-8` | Coloane: `Pozitie`, `Username`, `Puncte`, `Lectii completate` |
| JSON | `/api/clasament/exportJSON` | `application/json; charset=utf-8` | Array de obiecte cu `pozitie`, `username`, `puncte`, `lectii_completate` |

Implementarea foloseste `fputcsv()` pentru CSV (escape automat al delimitatorilor) si `json_encode()` cu flag-urile `JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE` pentru JSON. Rutarea se face prin `controllers/ApiController.php`, iar generarea fisierelor se afla in `controllers/ClasamentController.php`, metodele `exportCSV()` si `exportJSON()`.

**Exemplu CSV:**

```csv
Pozitie,Username,Puncte,"Lectii completate"
1,ana_gardenia,1250,18
2,vlad_botanist,980,14
3,maria_seeds,820,12
```

**Exemplu JSON:**

```json
[
  {
    "pozitie": 1,
    "username": "ana_gardenia",
    "puncte": 1250,
    "lectii_completate": 18
  }
]
```

### Flux RSS

Top 10 cei mai sarguinciosi utilizatori este expus ca flux RSS 2.0 prin `XMLWriter` la `/rss`. Endpoint-ul `/api/rss/clasament/{count}` permite parametrizarea numarului de elemente. Fluxul respecta specificatia RSS 2.0 si include `title`, `link`, `description`, `pubDate` si `item`-uri individuale pentru fiecare utilizator.

## Masuri de securitate

Aplicatia implementeaza urmatoarele masuri pentru protejarea datelor si a sesiunilor:

- **Hash-uirea parolelor** — toate parolele sunt stocate ca hash bcrypt prin `password_hash($parola, PASSWORD_DEFAULT)` la inregistrare si la schimbarea parolei. Verificarea la login se face cu `password_verify()` (vezi `controllers/ApiController.php`).
- **Autentificare JWT** — dupa login, serverul genereaza un token JWT semnat cu un secret incarcat din `includes/config/secrets.php`. Tokenul este salvat intr-un cookie `HttpOnly` cu atributul `SameSite=Strict`, ceea ce previne accesul din JavaScript si reduce riscul de CSRF.
- **Prevenire SQL injection** — toate interogarile catre baza de date trec prin wrapper-ul `DB` (`bd/DB.php`), care foloseste exclusiv PDO cu prepared statements si parametri legati. Nu se face concatenare de string-uri SQL cu valori introduse de utilizator.
- **Prevenire XSS** — motorul de template-uri (`views/View.php`) aplica automat `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` pentru orice placeholder de forma `{{var}}` (folosit pentru date provenite de la utilizator). Sintaxa `{{{var}}}` este folosita doar pentru HTML construit pe server, considerat sigur.
- **Prevenire XSS in client** — mesajele dinamice si datele venite din API sunt afisate cu `textContent` sau trecute prin `encodeHTML()` inainte de includerea in fragmente HTML. Panoul de administrare encodeaza titluri, categorii, username-uri si email-uri in randarile dinamice.
- **Control acces** — `includes/AuthHelper.php` (`getAuthUser()`) valideaza tokenul JWT si verifica statusul de cont (banat sau nu) la fiecare cerere. Verificarea rolului de administrator se face in controllere prin `ApiController::requireAdmin()` si `AdminPanelController::requireAdmin()`, folosind `UserModel::isAdministrator()` si `AdminPanelModel::getAdminRank()`. Metodele admin individuale verifica rang-ul minim necesar (≥ 2 pentru gestionarea utilizatorilor, ≥ 3 pentru gestionarea altor administratori).
- **Conturi banate** — utilizatorii cu `status_cont = 'Banned'` au cookie-ul JWT sters imediat si sunt redirectati catre pagina `/banned`. Cererile API primesc raspuns JSON cu codul `ACCOUNT_BANNED`.
- **Validare upload imagini** — uploadurile de poze de profil (`ApiController::updatePhoto`) verifica extensia fisierului (`jpg`, `jpeg`, `png`, `webp`) inainte de a-l salva in `images/profil/` sub un nume unic generat cu `uniqid()`.

## Structura proiectului

```text
Proiect-Tehnologii-Web/
|
|-- router.php                       # Entry point: rutare pe segmente URL
|-- .htaccess                        # Rewrite catre router.php
|-- README.md
|-- LICENSE                          # Licenta MIT pentru cod sursa
|
|-- bd/                              # Baza de date
|   |-- db.config.php                # Credentiale conexiune MySQL
|   |-- DB.php                       # Wrapper PDO static (getData, getRow, execute, lastInsertId)
|   |-- user.sql                     # Schema tabele utilizatori si admin
|   |-- lesson.sql                   # Schema tabele lectii, categorii, campuri, progres, comentarii
|   |-- test.sql                     # Schema tabele teste, intrebari, optiuni, attempts
|   `-- populate.sql                 # Date initiale demonstrative
|
|-- includes/
|   |-- AuthHelper.php               # Verificare token JWT + extragere user din cookie
|   |-- JwtHelper.php                # Wrapper firebase/php-jwt
|   `-- config/
|       |-- Autoload.php             # Autoload manual din controllers/, models/, views/, bd/
|       |-- Config.php               # Constante globale
|       |-- JwtConfig.php            # Configurare emitent JWT, expirare
|       |-- secrets.example.php      # Exemplu de cheie JWT (commit-uit)
|       `-- secrets.php              # Cheia JWT efectiva (NU se commit-eaza)
|
|-- controllers/                     # Logica de rutare pe actiuni
|   |-- Controller.php               # Clasa de baza abstracta (instantiaza Model + View)
|   |-- IndexController.php
|   |-- AuthController.php           # Login, register, logout
|   |-- ApiController.php            # Toate endpoint-urile JSON sub /api/
|   |-- ProfilController.php
|   |-- ClasamentController.php      # Pagina clasament + export CSV/JSON
|   |-- RssController.php            # Generare RSS 2.0 cu XMLWriter
|   |-- GradinaController.php
|   |-- LectieController.php
|   |-- ListaLectiiController.php
|   |-- ToateLectiiController.php
|   |-- TestController.php
|   |-- TestResultController.php
|   |-- CreateLessonController.php   # Creare lectie + ciorne
|   |-- CreateTestController.php
|   |-- AdminPanelController.php
|   `-- HelpController.php
|
|-- models/                          # Acces la date (cate un model per controller)
|   |-- AuthModel.php
|   |-- ApiModel.php
|   |-- ClasamentModel.php
|   |-- ProfilModel.php
|   |-- LectieModel.php
|   |-- TestModel.php
|   |-- AdminPanelModel.php
|   `-- ... (cate un model per controller)
|
|-- views/                           # Randare HTML (cate o vedere per controller)
|   |-- View.php                     # Clasa de baza: procesare template + escape {{var}} cu htmlspecialchars
|   `-- *View.php
|
|-- templates/                       # Template-uri .tpl cu inlocuiri {{var}} (escape XSS) si {{{var}}} (raw)
|   |-- index.tpl
|   |-- login.tpl, register.tpl
|   |-- lectie.tpl, lista_lectii.tpl, toate_lectiile.tpl
|   |-- test.tpl, test_result.tpl
|   |-- clasament.tpl                # Include butoane export CSV/JSON
|   |-- profil.tpl, gradina.tpl
|   |-- create_lesson.tpl, create_test.tpl
|   |-- admin_panel.tpl
|   |-- help.tpl, 404.tpl, banned.tpl
|   `-- partials/
|       |-- nav.tpl                  # Bara de navigatie + meniu hamburger
|       `-- sidebar_lectie.tpl       # Sidebar afisat pe pagina de lectie
|
|-- css/                             # Stiluri per pagina (18 fisiere)
|   |-- global.css                   # Navigatie, footer, hamburger menu
|   `-- *.css                        # Cate un fisier per pagina
|
|-- javascripts/                     # Logica client-side per pagina
|   |-- global.js
|   `-- *.js                         # Apeluri AJAX, validari client
|
|-- images/                          # Resurse vizuale
|   |-- index/                       # Banner si pictograme pagina principala
|   |-- categorii/                   # Imagini categorii
|   |-- lectii/                      # Imagini lectii
|   |-- profil/                      # Poze de profil utilizatori
|   `-- misc/
|
|-- data/
|   `-- help.txt                     # Continut pagina de ajutor
|
|-- documentatie/
|   |-- requirements.html            # Specificatia cerintelor software (Scholarly HTML)
|   |-- api-services.md              # Documentatie separata pentru serviciile API
|   `-- DiagrameC4/                  # Diagrame arhitecturale C4
|
`-- util/
    |-- composer.json                # Dependinta: firebase/php-jwt ^7.0
    |-- composer.lock
    `-- vendor/                      # Dependinte instalate de Composer
```

## Model de date

Baza de date `gat` (MySQL / MariaDB, encoding `utf8mb4_unicode_ci`) este definita in fisierele din directorul `bd/`. Schema este impartita in trei domenii: utilizatori si roluri (`user.sql`), continut educational (`lesson.sql`) si testare (`test.sql`).

### Tabele utilizatori si roluri

#### `utilizatori`

| Coloana | Tip | Restrictii | Descriere |
|---|---|---|---|
| `id` | INT | PK, AUTO_INCREMENT | Identificator unic |
| `username` | VARCHAR(50) | UNIQUE NOT NULL | Nume utilizator |
| `parola` | VARCHAR(255) | NOT NULL | Hash bcrypt (`password_hash`) |
| `email` | VARCHAR(100) | NOT NULL | Adresa email |
| `poza_profil` | VARCHAR(200) | — | Cale catre poza |
| `data_inregistrare` | DATETIME | DEFAULT NOW() | Data crearii contului |
| `status_cont` | ENUM(`Activ`, `Banned`) | DEFAULT `Activ` | Status cont |

#### `utilizatori_normali`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_utilizator` | INT | FK → `utilizatori(id)` ON DELETE CASCADE |
| `puncte` | INT | DEFAULT 0 — folosit pentru clasament |

#### `admin`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_utilizator` | INT | FK → `utilizatori(id)` ON DELETE CASCADE |
| `rank` | INT | 1 = creator lectii, 2 = admin, 3 = admin maxim |

### Tabele continut educational

#### `categorii`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `nume` | VARCHAR(100) NOT NULL | Numele categoriei |
| `descriere` | TEXT | Descriere lunga |
| `imagine` | VARCHAR(200) | Iconita |
| `imagine_banner` | VARCHAR(200) | Banner |
| `slug` | VARCHAR(100) UNIQUE | URL friendly |

#### `lectii`

| Coloana | Tip | Restrictii | Descriere |
|---|---|---|---|
| `id` | INT PK | — | — |
| `titlu` | VARCHAR(128) NOT NULL | DEFAULT 'Lectie fara titlu' | Titlul lectiei |
| `descriere` | TEXT | DEFAULT 'Adauga descriere' | Scurta descriere |
| `dificultate` | ENUM | `Începător` / `Intermediar` / `Avansat` | Nivel |
| `id_categorie` | INT | FK → `categorii(id)` ON DELETE SET NULL | — |
| `id_autor` | INT | FK → `utilizatori(id)` ON DELETE CASCADE | Creator |
| `moment_propice` | VARCHAR(100) | — | Sezon/luna recomandata |
| `data_publicare` | DATETIME | DEFAULT NOW() | — |
| `status` | ENUM | `draft` / `publicata`, DEFAULT `draft` | Vizibilitate publica |
| `imagine_banner` | VARCHAR(200) | — | Banner lectie |
| `slug` | VARCHAR(150) UNIQUE | — | URL friendly |

#### `campuri_lectie`

Blocuri modulare de continut pentru lectii.

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_lectie` | INT | FK → `lectii(id)` ON DELETE CASCADE |
| `imagine` | VARCHAR(200) | Cale imagine (pentru tip 2) |
| `pozitionare_imagine` | ENUM | `Stanga` / `Dreapta` / `Mijloc` |
| `continut` | TEXT | Text liber sau JSON (pentru tip 4) |
| `sfat_practic` | TEXT | Text sfat (pentru tip 3) |
| `ordine` | INT NOT NULL | Ordinea afisarii in lectie |
| `tip` | INT | 1 = paragraf text, 2 = imagine, 3 = sfat practic, 4 = sectiune pe 2 coloane |

Pentru tipul 4, coloana `continut` stocheaza un JSON cu structura:

```json
{
  "tip_stanga": "text|imagine",
  "tip_dreapta": "text|imagine",
  "text_stanga": "...",
  "text_dreapta": "...",
  "img_stanga": "...",
  "img_dreapta": "..."
}
```

#### `progres`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_utilizator` | INT | FK → `utilizatori(id)` ON DELETE CASCADE |
| `id_lectie` | INT | FK → `lectii(id)` ON DELETE CASCADE |
| `scor` | INT | DEFAULT 0 |
| `data_ultima_actualizare` | DATETIME | DEFAULT NOW() |
| `finalizat` | BOOLEAN | DEFAULT FALSE |
| **UNIQUE** | `(id_utilizator, id_lectie)` | Un singur progres per pereche |

#### `comentarii`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_lectie` | INT NOT NULL | FK → `lectii(id)` ON DELETE CASCADE |
| `id_utilizator` | INT NOT NULL | FK → `utilizatori(id)` ON DELETE CASCADE |
| `continut` | TEXT NOT NULL | Continutul comentariului |
| `data_publicare` | DATETIME | DEFAULT NOW() |

### Tabele teste

#### `teste`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_lectie` | INT NOT NULL | FK → `lectii(id)` ON DELETE CASCADE |
| `premiu` | VARCHAR(200) | Descriere premiu |
| `timp_limita` | INT NOT NULL | Secunde |
| `punctaj_maxim` | INT NOT NULL | CHECK (≤ 100) |
| `punctaj_minim` | INT NOT NULL | Prag de promovare |

#### `intrebare`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_test` | INT NOT NULL | FK → `teste(id)` ON DELETE CASCADE |
| `textul_intrebarii` | VARCHAR(200) NOT NULL | — |
| `imagine_asociata` | VARCHAR(200) | Imagine optionala |
| `alegeri_multiple` | BOOLEAN | DEFAULT FALSE (raspuns unic / multiplu) |
| `punctaj` | INT NOT NULL | Punctaj acordat la raspuns corect |

#### `optiuni_intrebare`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_intrebare` | INT NOT NULL | FK → `intrebare(id)` ON DELETE CASCADE |
| `textul_optiunii` | VARCHAR(200) NOT NULL | — |
| `este_corecta` | BOOLEAN | DEFAULT FALSE |

#### `test_attempt`

| Coloana | Tip | Descriere |
|---|---|---|
| `id` | INT PK | — |
| `id_test` | INT NOT NULL | FK → `teste(id)` ON DELETE CASCADE |
| `id_utilizator` | INT NOT NULL | FK → `utilizatori(id)` ON DELETE CASCADE |
| `score` | INT | DEFAULT 0 |
| `passed` | BOOLEAN | DEFAULT FALSE |
| `started_at` | TIMESTAMP | DEFAULT NOW() |
| `completed_at` | TIMESTAMP | NULL pana la finalizare |
| `attempt_status` | ENUM | `FINALIZAT` / `IN_PROGRES`, DEFAULT `IN_PROGRES` |

### Diagrama relatiilor

```text
utilizatori 1 ─── 1 utilizatori_normali
       \
        └─ 1 ─── 1 admin
        \
         ├─ 1 ─── N lectii (id_autor)
         │          \
         │           ├─ N campuri_lectie
         │           ├─ N comentarii
         │           └─ 1 ─── 1 teste
         │                      \
         │                       ├─ N intrebare ─── N optiuni_intrebare
         │                       └─ N test_attempt
         \
          └─ 1 ─── N comentarii

utilizatori 1 ─── N progres ─── N 1 lectii
categorii   1 ─── N lectii
```

## Directii viitoare

- Extinderea exportului si la lectii/progres in formate CSV si JSON.
- Normalizarea completa a textelor cu diacritice in fisierele SQL existente.
- Validarea HTML/CSS cu instrumente W3C.
- Adaugarea de teste automate pentru API.
- Extinderea continutului educational cu sezoane, plante si activitati noi.

## Licenta

Codul sursa al proiectului este distribuit sub licenta MIT.

Continutul educational si resursele media create pentru proiect sunt distribuite sub licenta Creative Commons Attribution 4.0 International (CC BY 4.0), cu exceptia resurselor pentru care este indicata explicit o alta licenta.

## Autori

Proiect realizat de studenti , anul  II, Facultatea de Informatica, UAIC Iasi, in cadrul disciplinei **Tehnologii Web**, anul universitar 2024–2025.

*Matasel Sara-Giulia*
*Plesca George-Claudiu*
