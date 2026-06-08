<?php

// Model pentru profil — citeste datele utilizatorului si statisticile lui, plus update-uri pe profil
// Folosit de ProfilController (afisare /profil + GET /api/profil) si ApiController (PUT-uri pentru update)
class ProfilModel {

    // Returneaza datele user-ului normal cu punctele lui din 'utilizatori_normali'
    // INNER JOIN deliberat: daca user-ul nu e in 'utilizatori_normali' (e admin), intoarce null
    // -> ProfilController::loadUser foloseste asta pentru a decide rolul (fallback la getAdmin)
    public function getNormalUser($user_id) {
        return DB::getRow("SELECT u.*, un.puncte FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator WHERE u.id = ?",
            [$user_id]);
    }

    // Returneaza datele admin-ului cu rang-ul lui din 'admin'
    // INNER JOIN — daca user-ul nu e admin, intoarce null (semnal pentru loadUser sa cada pe getNormalUser)
    public function getAdmin($user_id) {
        return DB::getRow("SELECT u.*, a.rank FROM utilizatori u
            JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?",
            [$user_id]);
    }

    // Numarul de lectii finalizate de user (test promovat = finalizat=1)
    // Nu filtreaza pe l.status='publicata' — daca o lectie a fost depublicata dupa ce user-ul a terminat-o, tot conteaza
    // [$user_id])['total'] = accesare directa a campului 'total' din rand; COUNT garanteaza ca randul exista
    public function getLectiiCompletate($user_id) {
        return DB::getRow("SELECT COUNT(*) AS total FROM progres
            WHERE id_utilizator = ? AND finalizat = 1",
            [$user_id])['total'];
    }

    // Numarul de "plante" castigate = lectii finalizate al caror test are premiu setat
    // (in joc, fiecare premiu e o "planta" care se adauga in gradina user-ului)
    // ATENTIE: daca o lectie are mai multe teste cu premiu (tabela 'teste' nu are UNIQUE pe id_lectie),
    // JOIN-ul multiplica si COUNT devine inflat. In practica curenta = 1 test/lectie, deci e OK
    public function getPlanteCastigate($user_id) {
        return DB::getRow("SELECT COUNT(*) AS total FROM progres p
            JOIN lectii l ON p.id_lectie = l.id
            JOIN teste t ON t.id_lectie = l.id
            WHERE p.id_utilizator = ? AND p.finalizat = 1
            AND t.premiu IS NOT NULL AND t.premiu != ''",
            [$user_id])['total'];
    }

    // Pozitia user-ului in clasament (1 = primul loc, valori mai mari = mai jos)
    // Strategie: numara cati useri au STRICT mai multe puncte decat user-ul curent, apoi +1
    // -> daca nimeni nu are mai multe puncte, COUNT=0 si pozitia = 1 (primul loc)
    // -> in caz de egalitate la puncte, useri cu acelasi scor primesc aceeasi pozitie (nu se departajeaza)
    public function getPozitie($user_id) {
        return DB::getRow("SELECT COUNT(*) + 1 AS pozitie FROM utilizatori_normali
            WHERE puncte > (SELECT puncte FROM utilizatori_normali WHERE id_utilizator = ?)",
            [$user_id])['pozitie'];
    }

    // Ultimele 3 lectii finalizate de user (folosite la sectiunea "Activitate recenta" din profil)
    // ORDER BY data_ultima_actualizare DESC + LIMIT 3 = cele mai recente trei
    public function getActivitate($user_id) {
        return DB::getData("SELECT l.titlu, l.id, l.slug, p.data_ultima_actualizare
            FROM progres p JOIN lectii l ON p.id_lectie = l.id
            WHERE p.id_utilizator = ? AND p.finalizat = 1
            ORDER BY p.data_ultima_actualizare DESC
            LIMIT 3", [$user_id]);
    }

    // Progresul pe categorii — pentru fiecare categorie returneaza nr total lectii publicate + nr finalizate de user
    // Folosit pentru bara de progres "X/Y completate" per categorie in dashboard-ul de profil
    public function getProgresCategori($user_id) {
        // Doua LEFT JOIN-uri: categorii -> lectii (doar publicate) -> progres (doar pentru user_id si finalizat)
        // LEFT JOIN ca sa apara si categoriile fara lectii sau fara progres (cu count=0)
        // Conditia 'p.id_utilizator = ?' e pe ON (nu WHERE) — altfel pierdem categoriile la care user-ul nu are progres
        // COUNT ignora NULL: lectii fara progres -> p.id NULL -> nu numarat
        // UNIQUE(id_utilizator, id_lectie) din 'progres' garanteaza max 1 progres/lectie/user -> count corect, fara duplicate
        return DB::getData("SELECT c.nume, c.id,
            COUNT(l.id) AS total_lectii,
            COUNT(p.id) AS lectii_completate
            FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            LEFT JOIN progres p ON p.id_lectie = l.id AND p.id_utilizator = ? AND p.finalizat = 1
            GROUP BY c.id, c.nume ORDER BY c.nume", [$user_id]);
    }

    // Verifica daca username-ul e deja folosit de ALT user (id != $user_id permite user-ului sa-si salveze acelasi username)
    // Returneaza rand cu id-ul user-ului care detine numele, sau null daca e liber
    // Folosit in ApiController inainte de updateUser ca sa nu cada constraint-ul UNIQUE
    public function checkUsername($username, $user_id) {
        return DB::getRow("SELECT id FROM utilizatori WHERE username = ? AND id != ?",
            [$username, $user_id]);
    }

    // ===== UPDATE-uri (folosite din PUT /api/profil*) =====
    // Toate folosesc prepared statements (?) — protectie SQL injection
    // Toate folosesc DB::execute (nu getRow/getData) pentru ca nu intereseaza randul rezultat, doar efectul

    // Update simultan username + email (un singur UPDATE pentru atomicitate — fie ambele, fie niciuna)
    public function updateUser($username, $email, $user_id) {
        DB::execute("UPDATE utilizatori SET username = ?, email = ? WHERE id = ?",
            [$username, $email, $user_id]);
    }

    // Update parola — primeste DEJA criptata (password_hash facut in ApiController::updateParola)
    // Modelul nu cripteaza singur ca sa nu se faca dublu hash din greseala
    public function updateParola($parola_criptata, $user_id) {
        DB::execute("UPDATE utilizatori SET parola = ? WHERE id = ?",
            [$parola_criptata, $user_id]);
    }

    // Update poza profil — primeste calea relativa (ex: 'images/profiluri/poza_5.jpg'), nu fisierul in sine
    // Upload-ul efectiv (mutarea fisierului) se face in ApiController inainte de a chema metoda asta
    public function updatePoza($cale, $user_id) {
        DB::execute("UPDATE utilizatori SET poza_profil = ? WHERE id = ?",
            [$cale, $user_id]);
    }
}

