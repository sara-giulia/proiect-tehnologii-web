# Documentatie servicii API

Acest document descrie serviciile API expuse de aplicatia GaT - Gardening Tutor.

## Prefix API

Toate serviciile API intra prin ruta:

```text
/api/{resource}/{id?}/{sub?}
```

Controller central:

```text
controllers/ApiController.php
```

Exemplu pentru utilizare serviciu API standard

```text
http://localhost/Proiect-Tehnologii-Web/api/lectii
```

## Format raspuns

Raspuns de succes:

```json
{
  "success": true,
  "data": {}
}
```

Raspuns de eroare:

```json
{
  "success": false,
  "eroare": "Mesaj eroare"
}
```

Unele controllere apelate din `ApiController` trimit raspunsuri JSON proprii prin `View::sendJson()` sau `View::sendApiJson()`, dar conventia generala ramane `success` plus date sau mesaj de eroare.

## Autentificare

API-ul accepta doua mecanisme:

| Mecanism | Utilizare |
|---|---|
| Cookie `gat_token` `HttpOnly` | Cereri AJAX din browser. |
| Header `Authorization: Bearer <token>` | Clienti externi/API. |

Pentru serviciile marcate cu `[AUTH]`, utilizatorul trebuie sa fie autentificat. Pentru serviciile marcate cu `[ADMIN]`, utilizatorul trebuie sa fie administrator. Pentru unele servicii admin este necesar si rang minim.

## CORS si metode HTTP

`ApiController` seteaza:

```text
Content-Type: application/json; charset=utf-8
Access-Control-Allow-Origin: *
Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS
Access-Control-Allow-Headers: Content-Type
```

Pentru `OPTIONS`, raspunsul este `204 No Content`.

## Auth

| Metoda | Endpoint | Acces | Body | Descriere |
|---|---|---|---|---|
| POST | `/api/auth/login` | Public | `username`, `parola` | Autentifica utilizatorul, seteaza cookie-ul `gat_token` si returneaza tokenul JWT. |
| POST | `/api/auth/register` | Public | `username`, `email`, `parola` | Creeaza un cont nou, valideaza unicitatea username/email si seteaza cookie-ul `gat_token`. |
| POST | `/api/auth/logout` | Public | - | Sterge cookie-ul `gat_token`. |

## Categorii

| Metoda | Endpoint | Acces | Parametri | Descriere |
|---|---|---|---|---|
| GET | `/api/categorii` | Public | - | Returneaza lista tuturor categoriilor. |
| GET | `/api/categorii/{slug}` | Public | `slug` | Returneaza detalii despre categorie si lectiile asociate. |

## Lectii

| Metoda | Endpoint | Acces | Parametri | Descriere |
|---|---|---|---|---|
| GET | `/api/lectii` | Public | optional `categorie`, `dificultate` | Returneaza lectiile publicate, cu filtrare optionala. |
| GET | `/api/lectii/{slug}` | Public | `slug` | Returneaza detaliile unei lectii. |
| GET | `/api/categorie/{slug}` | Public | `slug` | Returneaza datele folosite de pagina unei categorii: categoria si lectiile ei. |
| GET | `/api/lectie/{slug}` | Public | `slug` | Returneaza datele folosite de pagina unei lectii. |

## Comentarii

| Metoda | Endpoint | Acces | Body | Descriere |
|---|---|---|---|---|
| GET | `/api/comentarii/{id_lectie}` | Public | - | Returneaza comentariile unei lectii. Daca exista utilizator curent, raspunsul include `user_id` si `is_admin`. |
| POST | `/api/comentarii/{id_lectie}` | `[AUTH]` | `continut` | Adauga un comentariu. Textul nu poate fi gol si are maximum 1000 caractere. |
| DELETE | `/api/comentarii/{id_comentariu}` | `[ADMIN]` | - | Sterge comentariul cu id-ul primit in URL. |

## Teste

| Metoda | Endpoint | Acces | Body / parametri | Descriere |
|---|---|---|---|---|
| GET | `/api/test/{id}/start` | `[AUTH]` | `id` test | Porneste sau continua o incercare de test si returneaza datele necesare pentru test. |
| POST | `/api/test-attempt/{attempt_id}/submit` | `[AUTH]` | `optiune_aleasa` | Trimite raspunsurile, calculeaza scorul si intoarce redirectul catre rezultat. |
| GET | `/api/test-attempt/{attempt_id}` | `[AUTH]` | `attempt_id` | Returneaza datele rezultatului final pentru incercarea de test. |

## Creare teste

| Metoda | Endpoint | Acces | Body | Descriere |
|---|---|---|---|---|
| GET | `/api/create-test/load` | `[ADMIN]` | - | Endpoint auxiliar/deprecated; intoarce raspuns fara date utile. |
| POST | `/api/create-test/preview` | `[ADMIN]` | date formular test | Returneaza datele pentru previzualizarea testului. |
| POST | `/api/create-test/save` | `[ADMIN]` | date formular test | Valideaza si salveaza testul. Raspunsul include redirectul potrivit. |

## Profil

| Metoda | Endpoint | Acces | Body | Descriere |
|---|---|---|---|---|
| GET | `/api/profil` | `[AUTH]` | - | Returneaza datele profilului curent. |
| PUT | `/api/profil` | `[AUTH]` | `username`, `email` | Actualizeaza username-ul si emailul utilizatorului curent. |
| PUT | `/api/profil/parola` | `[AUTH]` | `parola_veche`, `parola_noua` | Schimba parola dupa verificarea parolei vechi. |
| POST | `/api/profil/photo` | `[AUTH]` | fisier `poza_profil` | Incarca poza de profil. Accepta `jpg`, `jpeg`, `png`, `webp`. |

## Gradina

| Metoda | Endpoint | Acces | Parametri | Descriere |
|---|---|---|---|---|
| GET | `/api/gradina` | `[AUTH]` | - | Returneaza plantele/progresul utilizatorului curent. |

## Clasament

| Metoda | Endpoint | Acces | Parametri | Descriere |
|---|---|---|---|---|
| GET | `/api/clasament` | Public | optional `limit`, implicit 10, max 50 | Returneaza topul utilizatorilor dupa puncte. |
| GET | `/api/clasament/me` | `[AUTH]` | - | Returneaza pozitia utilizatorului curent in clasamentul global. |
| GET | `/api/clasament/exportJSON` | Public | - | Exporta clasamentul in format JSON. |
| GET | `/api/clasament/exportCSV` | Public | - | Exporta clasamentul in format CSV. |

## Creare lectii

| Metoda | Endpoint | Acces | Body |
|---|---|---|---|
| GET | `/api/create-lesson/load` | `[ADMIN]` | - |
| POST | `/api/create-lesson/preview` | `[ADMIN]` | date formular lectie |
| POST | `/api/create-lesson/save` | `[ADMIN]` | date formular lectie si fisiere |
| POST | `/api/create-lesson/save/{id}` | `[ADMIN]` | date formular lectie si fisiere |

Descrieri:

| Endpoint | Descriere |
|---|---|
| `/api/create-lesson/load` | Endpoint auxiliar; implementarea curenta raspunde cu `404` si `No data`. |
| `/api/create-lesson/preview` | Intoarce datele trimise pentru previzualizarea lectiei. |
| `/api/create-lesson/save` | Valideaza si salveaza o lectie noua. |
| `/api/create-lesson/save/{id}` | Valideaza si salveaza modificarile unei lectii existente. |

## Admin panel

Toate endpoint-urile de mai jos cer autentificare de administrator. Pentru actiunile marcate cu rang `2`, adminul trebuie sa aiba rang cel putin 2.

| Metoda | Endpoint | Rang minim | Body | Descriere |
|---|---|---:|---|---|
| GET | `/api/admin-panel/me` | 1 | - | Returneaza rangul adminului curent. |
| GET | `/api/admin-panel/lessons` | 1 | - | Returneaza lectiile create de adminul curent. |
| GET | `/api/admin-panel/admins` | 1 | - | Returneaza lista administratorilor. |
| GET | `/api/admin-panel/drafts` | 1 | - | Returneaza drafturile adminului curent. |
| DELETE | `/api/admin-panel/lessons` | 1 | `target_id` | Sterge o lectie asupra careia adminul are drepturi. |
| DELETE | `/api/admin-panel/tests` | 1 | `target_id` | Sterge un test asupra caruia adminul are drepturi. |
| GET | `/api/admin-panel/users` | 2 | - | Returneaza utilizatorii normali. |
| GET | `/api/admin-panel/users/banned` | 2 | - | Returneaza utilizatorii banati. |
| GET | `/api/admin-panel/lessons/other` | 2 | - | Returneaza lectiile altor administratori gestionabili. |
| GET | `/api/admin-panel/admins/inferior` | 2 | - | Returneaza administratorii de rang inferior. |
| PATCH | `/api/admin-panel/admins/rank` | 2 | `target_id`, `new_rank` | Actualizeaza rangul unui administrator. |
| PATCH | `/api/admin-panel/admins/remove` | 2 | `target_id` | Elimina drepturile de administrator. |
| PATCH | `/api/admin-panel/users/ban` | 2 | `target_id` | Baneaza un utilizator normal. |
| PATCH | `/api/admin-panel/users/unban` | 2 | `target_id` | Debaneaza un utilizator. |

## RSS prin API

| Metoda | Endpoint | Acces | Parametri | Descriere |
|---|---|---|---|---|
| GET | `/api/rss/clasament` | Public | - | Returneaza flux RSS pentru clasament, implicit 10 utilizatori. |
| GET | `/api/rss/clasament/{count}` | Public | `count` numar pozitiv | Returneaza flux RSS cu numarul cerut de utilizatori. |

## Status codes frecvente

| Status | Semnificatie |
|---|---|
| `200 OK` | Cerere executata cu succes. |
| `201 Created` | Resursa creata, de exemplu cont sau comentariu. |
| `204 No Content` | Raspuns fara continut, de exemplu `OPTIONS`. |
| `400 Bad Request` | Date lipsa sau invalide. |
| `401 Unauthorized` | Lipsa autentificare sau token invalid. |
| `403 Forbidden` | Cont banat, lipsa drepturi sau rang insuficient. |
| `404 Not Found` | Resursa sau actiunea nu exista. |
| `405 Method Not Allowed` | Metoda HTTP nu este acceptata pentru endpoint. |
| `409 Conflict` | Username sau email deja folosit. |
| `422 Unprocessable Entity` | Date cu format invalid, de exemplu email, parola sau fisier. |
