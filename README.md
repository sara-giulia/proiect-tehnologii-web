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
- [Specificatia cerintelor software](#specificatia-cerintelor-software)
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

Client:

- HTML
- CSS
- JavaScript
- Ajax / Fetch API

Server:

- PHP, fara framework Web
- Router propriu prin `router.php`
- Arhitectura de tip MVC simplificat: `controllers`, `models`, `views`, `templates`
- Servicii Web JSON prin ruta `/api`

Baza de date:

- MySQL / MariaDB
- SQL pentru creare si populare in directorul `bd/`

Dependinte:

- `firebase/php-jwt` pentru autentificare JWT
- `XMLWriter` pentru generarea fluxului RSS

## Functionalitati

- Autentificare si inregistrare utilizatori.
- Sesiune prin token JWT salvat in cookie `HttpOnly`.
- Lectii publicate, organizate pe categorii si accesibile prin URL-uri curate.
- Continut de lectie compus din paragrafe, imagini, sfaturi practice si sectiuni pe doua coloane.
- Niveluri de dificultate: Incepator, Intermediar, Avansat.
- Recomandari de moment propice pentru activitati de gradinarit.
- Teste cu intrebari, optiuni, punctaj maxim/minim, limita de timp si rezultat final.
- Monitorizarea progresului per utilizator si lectie.
- Profil utilizator cu actualizare de date, parola si poza.
- "Gradina" utilizatorului, folosita pentru sumarizarea progresului personal.
- Clasament al utilizatorilor dupa punctaj.
- Flux RSS pentru topul utilizatorilor, disponibil prin `/rss` si prin endpoint-ul `/api/rss/clasament`.
- Panou de administrare pentru lectii, teste, utilizatori, utilizatori banati, administratori si ranguri.
- Gestionare draft-uri pentru continut educational.
- API JSON pentru resursele principale ale aplicatiei.
- Pagina de ajutor bazata pe continut din `data/help.txt`.

## Instalare si rulare

### Cerinte preliminare

- PHP 8.x
- Apache cu `mod_rewrite` activ
- MySQL sau MariaDB
- Composer
- XAMPP, WAMP sau o configuratie echivalenta

Proiectul este configurat implicit pentru rulare in:

```text
http://localhost/Proiect-Tehnologii-Web/
```

### Instalare

1. Cloneaza sau copiaza proiectul in directorul serverului local:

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

5. Verifica datele de conectare in `bd/DB.config.php`:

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

Un utilizator neautentificat poate consulta lectii publice, categorii si clasamentul. Pentru testare, progres personal, profil si gradina proprie, utilizatorul trebuie sa se autentifice.

Flux tipic:

1. Utilizatorul isi creeaza cont sau se autentifica.
2. Alege o categorie, de exemplu `Semanat` sau `Irigare`.
3. Parcurge lectia si citeste sfaturile practice.
4. Porneste testul asociat lectiei.
5. La final, primeste scorul si progresul este actualizat.
6. Punctele obtinute contribuie la pozitia din clasament.

Administratorul poate crea lectii, edita continut, crea teste, vedea draft-uri, sterge lectii/teste si gestiona utilizatori in functie de permisiuni.

## Referinta API

Endpoint-urile principale sunt expuse sub `/api`. Majoritatea raspunsurilor API sunt JSON, iar serviciul Web pentru RSS raspunde in format XML/RSS.

### Autentificare

```http
POST /api/auth/register
POST /api/auth/login
POST /api/auth/logout
```

### Resurse publice de invatare

```http
GET /api/categorii
GET /api/categorii/{slug}
GET /api/lectii
GET /api/lectii?categorie={slug}&dificultate={nivel}
GET /api/lectii/{slug}
GET /api/categorie/{slug}
GET /api/lectie/{slug}
```

### Teste si progres

```http
GET  /api/test/{id}/start
POST /api/test-attempt/{id}/submit
GET  /api/gradina
GET  /api/profil
PUT  /api/profil
PUT  /api/profil/parola
POST /api/profil/photo
```

### Clasament si RSS

```http
GET /api/clasament
GET /api/rss/clasament
GET /api/rss/clasament/{count}
GET /rss
```

### Administrare

```http
GET    /api/admin-panel/me
GET    /api/admin-panel/lessons
GET    /api/admin-panel/lessons/other
GET    /api/admin-panel/drafts
GET    /api/admin-panel/users
GET    /api/admin-panel/users/banned
GET    /api/admin-panel/admins
GET    /api/admin-panel/admins/inferior
PATCH  /api/admin-panel/admins/rank
PATCH  /api/admin-panel/admins/remove
PATCH  /api/admin-panel/users/ban
PATCH  /api/admin-panel/users/unban
DELETE /api/admin-panel/lessons
DELETE /api/admin-panel/tests
```

## Specificatia cerintelor software

Aceasta sectiune urmeaza structura IEEE SRS, adaptata pentru proiectul GaT.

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
- Administrarea continutului si utilizatorilor.

#### 2.3 Clase de utilizatori si caracteristici

- Vizitator: poate consulta continut public si clasamentul.
- Utilizator autentificat: poate parcurge teste, salva progres, consulta profilul si gradina proprie.
- Creator de lectii: poate crea sau edita continut educational.
- Administrator: poate gestiona utilizatori, continut si teste.
- Administrator cu drepturi maxime: poate gestiona alti administratori si permisiuni.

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

- Serverul local ruleaza proiectul sub path-ul `/Proiect-Tehnologii-Web/`.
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
- draft-uri;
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

#### FR5 - Progres utilizator

Sistemul salveaza progresul pentru fiecare pereche utilizator-lectie, evitand duplicatele prin constrangere unica.

#### FR6 - Clasament

Sistemul calculeaza clasamentul utilizatorilor pe baza punctelor acumulate si il expune in interfata Web si prin API.

#### FR7 - RSS

Sistemul genereaza un flux RSS 2.0 pentru clasamentul celor mai sarguinciosi utilizatori. Fluxul este disponibil atat prin ruta `/rss`, cat si prin serviciul Web `/api/rss/clasament`, cu varianta parametrizata `/api/rss/clasament/{count}`.

#### FR8 - Administrare

Sistemul include un panou de administrare pentru lectii, teste, utilizatori, conturi banate, administratori si permisiuni.

#### FR9 - Profil utilizator

Utilizatorul autentificat poate vedea si actualiza datele personale, parola si poza de profil.

#### FR10 - Ajutor

Sistemul ofera o pagina de ajutor pentru orientarea utilizatorilor.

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
- Permisiunile admin controleaza actiunile de management.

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

Importul/exportul in formate deschise este sustinut partial prin servicii Web JSON si prin serviciul Web RSS. Pentru conformitate completa cu cerinta CSV, se recomanda adaugarea unui export CSV pentru clasament, lectii sau progres.

## Structura proiectului

```text
.
|-- bd/                 # Configurare DB, scheme SQL si date initiale
|-- controllers/        # Logica de rutare pe actiuni
|-- css/                # Stiluri pentru pagini
|-- data/               # Continut text auxiliar
|-- diagrams/           # Diagrame arhitecturale
|-- images/             # Resurse vizuale
|-- includes/           # Autoload, autentificare, JWT, configurari
|-- javascripts/        # Logica client-side si apeluri Ajax
|-- models/             # Acces la date
|-- templates/          # Template-uri HTML
|-- util/               # Composer si dependinte PHP
|-- views/              # Randare view-uri
|-- router.php          # Router principal
|-- .htaccess           # Rewrite catre router
`-- README.md
```

## Model de date

Entitati principale:

- `utilizatori` - conturi, credentiale, email, poza si status.
- `utilizatori_normali` - punctaj pentru utilizatorii obisnuiti.
- `admin` - administratori si ranguri.
- `permisiuni` - drepturi administrative.
- `categorii` - domenii de invatare.
- `lectii` - lectii publicate sau draft.
- `campuri_lectie` - blocuri de continut pentru lectii.
- `teste` - teste asociate lectiilor.
- `intrebare` - intrebari din teste.
- `optiuni_intrebare` - variante de raspuns.
- `test_attempt` - incercari de test.
- `progres` - progresul utilizatorului pentru fiecare lectie.

## Directii viitoare

- Adaugarea exportului CSV pentru clasament si progres.
- Normalizarea completa a textelor cu diacritice in fisierele SQL existente.
- Validarea HTML/CSS cu instrumente W3C.
- Adaugarea de teste automate pentru API.
- Documentatie Scholarly HTML separata pentru raportul final.
- Extinderea continutului educational cu sezoane, plante si activitati noi.

## Licenta

Codul sursa al proiectului este distribuit sub licenta MIT.

Continutul educational si resursele media create pentru proiect sunt distribuite sub licenta Creative Commons Attribution 4.0 International (CC BY 4.0), cu exceptia resurselor pentru care este indicata explicit o alta licenta.

## Autori

Proiect realizat de studenti , anul  II, Facultatea de Informatica, UAIC Iasi, in cadrul disciplinei **Tehnologii Web**, anul universitar 2024–2025.

*Matasel Sara-Giulia*
*Plesca George-Claude*
