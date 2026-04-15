<?php
    session_start();
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    try {
        $conn = new PDO("mysql:host=localhost;dbname=gat;charset=utf8", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Eroare conexiune: " . $e->getMessage());
    }

    $stmt = $conn->prepare("SELECT u.* FROM utilizatori u JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user) {
        header("Location: index.php");
        exit();
    }


    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $lectie = $_POST['lectie'];
        $timp_limita = $_POST['timp_limita'];
        $punctaj_maxim = $_POST['punctaj_maxim'];
        $punctaj_minim = $_POST['punctaj_minim'];
        $submitTest = true;


        $intrebari = $_POST['intrebari'] ?? [];      
        $valoare_adevar = $_POST['valoare_adevar'] ?? [];
        $imagine_asociata = $_FILES['imagine_asociata'] ?? [];
        $alegeri = $_POST['alegeri'] ?? [];
        $punctaj_intrebare = $_POST['punctaj_intrebare'] ?? [];

        $optiuni = $_POST['optiuni'] ?? [];

        $o_idx = 0;
        $s_idx = 0;

        

        // if(count($intrebari) < 5){
        //     echo '<span style="color: red;">Un test necesita cel putin 5 intrebari!</span>';
        //     $submitTest = false;
        // }



        //-------------------------------------------------------------------

        //asta aveai tu
        //$premiu = isset($_FILES['premiu']) && $_FILES['premiu']['error'] === 0 ? $_FILES['premiu']['name'] : null;

        // si asta am pus eu

        $premiu = null;
        if(isset($_FILES['premiu']) && $_FILES['premiu']['error'] === 0 && $_FILES['premiu']['size'] > 0){
            // if ul verifica daca exista premiu, daca nu a fost eroare la upload si daca fisierul nu e gol
            $ext = strtolower(pathinfo($_FILES['premiu']['name'], PATHINFO_EXTENSION));  // ia extensia gen png si asa
            if(in_array($ext, ['jpg','jpeg','png','webp'])){ // daca e din astea pe care le acceptamn noi
                $nume = uniqid() . '.' . $ext; // genereaza un numeunic.extensie
                $premiu = 'images/premii/' . $nume;  // pune calea 
                move_uploaded_file($_FILES['premiu']['tmp_name'], $premiu); // si muta fisierul in folder
            }
        }

        // -------------------------------------------------------------

        for($i=0;$i<count($intrebari);$i++){
            if(count($optiuni[$i])<2){
                echo '<span style="color: red;">Toate intrebarile necesita cel putin 2 optiuni!</span>';
                $submitTest = false;
            }
        }

        if($submitTest){

            $stmt = $conn->prepare("INSERT INTO teste (id_lectie, premiu, timp_limita, punctaj_minim, punctaj_maxim)
                                                VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim]);
            $test_id = $conn->lastInsertId();
            
            for($i=0;$i<count($intrebari);$i++){
                $alegeri_multiple = isset($alegeri[$i]) ? 1 : 0;
                $img = $imagine_asociata['name'][$i] ?? null;
                $stmt = $conn->prepare("INSERT INTO intrebare (id_test, textul_intrebarii, imagine_asociata, alegeri_multiple, punctaj)
                                                    VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$test_id, $intrebari[$i], $img, $alegeri_multiple, $punctaj_intrebare[$i]]);
                $question_id = $conn->lastInsertId();
                for($j=0;$j<count($optiuni[$i]);$j++){
                    $este_corecta = isset($valoare_adevar[$i][$j]) ? 1 : 0;
                    $stmt = $conn->prepare("INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta)
                                                        VALUES (?, ?, ?)");
                    $stmt->execute([$question_id, $optiuni[$i][$j], $este_corecta]);
                }
            }
            echo '<span style="color: lime;">'. 'Test creeat cu succes' . '</span>';
        }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează test</title>
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/create_test.css">    
    <link rel="stylesheet" href="/Proiect-Tehnologii-Web/css/test.css">
</head>
<body>
    <nav>
        <a href="index.php">Gardening Tutor</a>
        <a href="#">Lecții</a>
        <a href="clasament.php">Clasament</a>
        <a href="profil.php">Contul meu</a>
    </nav>

    <div class="editor-layout">
        <div class="formular">
            <h2>Creează un test nou</h2>
            <form method="POST" autocomplete="off" id="formTest" enctype="multipart/form-data">
                <label>Lectia
                <select name="lectie" id="lectie">
                    <?php
                    $stmt = $conn->prepare("SELECT id, titlu FROM lectii WHERE id_autor = :id");
                    $stmt->execute(['id' => $_SESSION['user_id']]);
                    while ($lectii = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <option value="<?= $lectii['id'] ?>"><?= $lectii['titlu'] ?></option>
                    <?php } ?>
                </select>
                    </label>
                <label>Punctaj maxim
                <input type="number" name="punctaj_maxim" id="punctaj_maxim" placeholder="Punctaj maxim" min="35" max="100" required>
                    </label>
                <label>Punctaj minim de trecere
                <input type="number" name="punctaj_minim" id="punctaj_minim" placeholder="Punctaj minim de trecere" min="1" max="100" required>
                    </label>

                <label>Timp limita
                <input type="number" name="timp_limita" placeholder="Timp limita (secunde)" min="60" required>
                    </label>
                <div id="fields-container"></div>

                <div class="buttons">
                <button type="button" id="btnAdaugaPremiu" onclick="adaugaPremiu()">Adaugă Premiu</button>
                <button type="button" onclick="adaugaIntrebari()">Adaugă Intrebare</button>
                </div>

                <button type="submit">Creează test</button>
            </form>
        </div>

        <div class="preview" id="preview">
            <h2>Preview</h2>
            <div id="preview-continut">
                <p style="color: gray;">Începe să scrii pentru a vedea preview-ul...</p>
            </div>
        </div>
    </div>

    <script src="./javascripts/create_test.js"></script>
</body>
</html>