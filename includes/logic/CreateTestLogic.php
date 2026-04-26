<?php
    session_start();
    require_once 'bd/db.php';
    require_once __DIR__ . '/../validators/TestValidator.php';
    

    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $userQuery = "SELECT u.* FROM utilizatori u JOIN admin a ON u.id = a.id_utilizator WHERE u.id = ?";
    $user = DB::getRow($userQuery, [$_SESSION['user_id']]);

    if(!$user) {
        header("Location: index.php");
        exit();
    }




    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $lectie = $_POST['lectie'];
        $timp_limita = $_POST['timp_limita'];
        $punctaj_maxim = $_POST['punctaj_maxim'];
        $punctaj_minim = $_POST['punctaj_minim'];
        


        $intrebari = $_POST['intrebari'] ?? [];      
        $valoare_adevar = $_POST['valoare_adevar'] ?? [];
        $imagine_asociata = $_FILES['imagine_asociata'] ?? [];
        $alegeri = $_POST['alegeri'] ?? [];
        $punctaj_intrebare = $_POST['punctaj_intrebare'] ?? [];

        $optiuni = $_POST['optiuni'] ?? [];

        $o_idx = 0;
        $s_idx = 0;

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


        $submitTest = TestValidator::verifyTestData($timp_limita, $punctaj_maxim, $punctaj_minim, count($intrebari), $punctaj_intrebare, $optiuni, $lectie, $user);

        if($submitTest){

            $insertTestQuery = "INSERT INTO teste (id_lectie, premiu, timp_limita, punctaj_minim, punctaj_maxim)
                                                VALUES (?, ?, ?, ?, ?)";
            $testParams = [$lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim];
            DB::execute($insertTestQuery, $testParams);
            $test_id = DB::lastInsertId();
            
            for($i=0;$i<count($intrebari);$i++){
                $alegeri_multiple = isset($alegeri[$i]) ? 1 : 0;
                $img = $imagine_asociata['name'][$i] ?? null;

                $insertQuestionQuery = "INSERT INTO intrebare (id_test, textul_intrebarii, imagine_asociata, alegeri_multiple, punctaj)
                                                    VALUES (?, ?, ?, ?, ?)";
                $questionParams = [$test_id, $intrebari[$i], $img, $alegeri_multiple, $punctaj_intrebare[$i]];

                DB::execute($insertQuestionQuery, $questionParams);
                $question_id = DB::lastInsertId();

                for($j=0;$j<count($optiuni[$i]);$j++){
                    $este_corecta = isset($valoare_adevar[$i][$j]) ? 1 : 0;
                    $insertOptionQuery = "INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta)
                                                        VALUES (?, ?, ?)";
                    $optionParams = [$question_id, $optiuni[$i][$j], $este_corecta];
                    DB::execute($insertOptionQuery, $optionParams);
                }
            }
            echo '<span style="color: lime;">'. 'Test creeat cu succes' . '</span>';
        }

    }
?>