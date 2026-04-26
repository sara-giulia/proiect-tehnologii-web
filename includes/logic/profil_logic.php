<?php
    require_once __DIR__ . '/../init.php';

    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    // verifica daca e admin
    $admin = DB::getRow("SELECT u.* FROM utilizatori u
        JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?", 
        [$_SESSION['user_id']]);

    // ia datele utilizatorului in functie de tip
    if($admin) {
        $user = $admin;
        $isAdmin = true;
    } else {
        $user = DB::getRow("SELECT u.*, un.puncte FROM utilizatori u
            JOIN utilizatori_normali un ON u.id = un.id_utilizator WHERE u.id = ?", 
            [$_SESSION['user_id']]);
        $isAdmin = false;
    }

    // statistici doar pt utilizatori normali
    $lectii_completate = 0;
    $plante_castigate = 0;
    $pozitie = null;

    if(!$isAdmin) {
        $lectii_completate = DB::getRow("SELECT COUNT(*) AS total FROM progres 
            WHERE id_utilizator = ? AND finalizat = 1", 
            [$_SESSION['user_id']])['total'];

        $plante_castigate = DB::getRow("SELECT COUNT(*) AS total FROM gradina 
            WHERE id_utilizator = ?", 
            [$_SESSION['user_id']])['total'];

        $pozitie = DB::getRow("SELECT COUNT(*) + 1 AS pozitie FROM utilizatori_normali 
            WHERE puncte > (SELECT puncte FROM utilizatori_normali WHERE id_utilizator = ?)", 
            [$_SESSION['user_id']])['pozitie'];

        // activitate recenta - ultimele 3 lectii completate
        $activitate = DB::getData("SELECT l.titlu, l.id, p.data_ultima_actualizare 
            FROM progres p JOIN lectii l ON p.id_lectie = l.id
            WHERE p.id_utilizator = ? AND p.finalizat = 1
            ORDER BY p.data_ultima_actualizare DESC
            LIMIT 3", [$_SESSION['user_id']]);

        // progres pe categorii
        $progres_categorii = DB::getData("SELECT c.nume, c.id,
            COUNT(l.id) AS total_lectii, COUNT(p.id) AS lectii_completate FROM categorii c
            LEFT JOIN lectii l ON l.id_categorie = c.id AND l.status = 'publicata'
            LEFT JOIN progres p ON p.id_lectie = l.id AND p.id_utilizator = ? AND p.finalizat = 1
            GROUP BY c.id, c.nume ORDER BY c.nume", [$_SESSION['user_id']]);
    }

    // data inregistrarii formatata
    $data = new DateTime($user['data_inregistrare']);
    $luna = $data->format('m/Y');

    $eroare = null;
    $succes = null;

    // daca vrea sa si modifice informatiile
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $username = !empty($_POST['username']) ? $_POST['username'] : $user['username'];
        $email = !empty($_POST['email']) ? $_POST['email'] : $user['email'];
        $parola_noua = $_POST['parola_noua'] ?? '';
        $parola_confirmare = $_POST['parola_confirmare'] ?? '';

        // verifica daca username ul e luat deja
        $check = DB::getRow("SELECT id FROM utilizatori WHERE username = ? AND id != ?", 
            [$username, $_SESSION['user_id']]);
        
        if($check){
            $eroare = "Username-ul este deja folosit!";
        } else {
            // actualizeaza username si email
            DB::execute("UPDATE utilizatori SET username = ?, email = ? WHERE id = ?",
                [$username, $email, $_SESSION['user_id']]);

            // actualizeaza parola daca a completat campul
            if(!empty($parola_noua)){
                if($parola_noua !== $parola_confirmare){
                    $eroare = "Parolele nu coincid!";
                } else {
                    $parola_criptata = password_hash($parola_noua, PASSWORD_DEFAULT);
                    DB::execute("UPDATE utilizatori SET parola = ? WHERE id = ?",
                        [$parola_criptata, $_SESSION['user_id']]);
                }
            }

            // upload poza profil
            if(isset($_FILES['poza_profil']) && $_FILES['poza_profil']['error'] === 0 && $_FILES['poza_profil']['size'] > 0){
                $ext = strtolower(pathinfo($_FILES['poza_profil']['name'], PATHINFO_EXTENSION));
                if(in_array($ext, ['jpg','jpeg','png','webp'])){
                    if(!is_dir('images/profil')){
                        mkdir('images/profil', 0777, true);
                    }
                    $nume = uniqid() . '.' . $ext;
                    $cale = 'images/profil/' . $nume;
                    move_uploaded_file($_FILES['poza_profil']['tmp_name'], $cale);
                    DB::execute("UPDATE utilizatori SET poza_profil = ? WHERE id = ?",
                        [$cale, $_SESSION['user_id']]);
                }
            }

            if(!$eroare){
                $_SESSION['username'] = $username;
                $succes = "Profilul a fost actualizat!";
                // reincarca datele
                $user = DB::getRow("SELECT u.*, un.puncte FROM utilizatori u
                    JOIN utilizatori_normali un ON u.id = un.id_utilizator WHERE u.id = ?", 
                    [$_SESSION['user_id']]);
            }
        }
    }
?>