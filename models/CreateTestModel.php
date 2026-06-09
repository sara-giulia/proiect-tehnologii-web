<?php

    require_once(dirname(__FILE__) ."/../bd/DB.php");
    class CreateTestModel{

    /*
        Returneaza toate lectiile disponibile pentru utilizatorul curent, care nu au deja un test asociat.
    */
        public function getLectii(){
            $query = "SELECT id, titlu from lectii l
                      WHERE id_autor = ? AND id NOT IN
                      (SELECT l.id FROM lectii l 
                      JOIN teste t ON l.id = t.id_lectie)
                      ";
            $auth = getAuthUser();
            $params = [$auth->user_id ?? 0];
            return DB::getData($query, $params);
        }

    
        /*
            Returneaza o lectie specifica daca aceasta exista, este disponibila pentru utilizatorul curent si nu are 
            deja un test asociat.
        */

        public function getLessonIfAuthor($lessonId, $userId){
            $query = "SELECT id, titlu from lectii l
                      WHERE id_autor = ? AND id = ?
                      AND id NOT IN
                      (SELECT l.id FROM lectii l 
                      JOIN teste t ON l.id = t.id_lectie)";
            $params = [$userId, $lessonId];
            return DB::getRow($query, $params);
        }

        /*
            Construieste optiunile de lectii disponibile pentru utilizatorul curent, care nu au deja un test asociat.
        */

        public function buildLessonOptions() {
            $lectii = $this->getLectii();
            $continutOptiuni = [];
            foreach ($lectii as $lectie) {
                $continutOptiuni[] = [
                    'lectie_id' => $lectie['id'],
                    'titlu' => htmlspecialchars($lectie['titlu'])
                ];
            }
            return $continutOptiuni;
        }

        /*
            Creeaza un test complet, inserand datele in baza de date. Aceasta functie este apelata dupa ce datele au fost validate cu 
            succes. Va avea loc o tranzactie pentru a asigura integritatea datelor, astfel incat daca apare 
            vreo eroare in timpul procesului de inserare, toate modificarile vor fi anulate.

        */


        public function createFullTest($data){ 
            try{
            $timp_limita = $data['timp_limita'];
            $punctaj_maxim = $data['punctaj_maxim'];
            $punctaj_minim = $data['punctaj_minim'];
            $intrebari = $data['intrebari'];
            $punctaj_intrebare = $data['punctaj_intrebare'];
            $optiuni = $data['optiuni'];
            $lectie = $data['lectie'];
            $alegeri = $data['alegeri'];
            $valoare_adevar = $data['valoare_adevar'];
            $imagine_asociata = $data['imagini_salvate'];
            $premiu = $data['premiu'];

            DB::beginTransaction();
            $test_id = $this->insertTest($lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim);
            for($index_intrebare=0;$index_intrebare<count($intrebari);$index_intrebare++){
                $alegeri_multiple = isset($alegeri[$index_intrebare]) ? 1 : 0;
                $img = $imagine_asociata[$index_intrebare] ?? null;
                $question_id = $this->insertQuestionsIntoTest($test_id, $intrebari[$index_intrebare], $img, $alegeri_multiple, $punctaj_intrebare[$index_intrebare]);

                for($index_optiune=0;$index_optiune<count($optiuni[$index_intrebare]);$index_optiune++){
                    $este_corecta = isset($valoare_adevar[$index_intrebare][$index_optiune]) ? 1 : 0;
                    $this->insertQuestionsOptionsIntoQuestions($question_id, $optiuni[$index_intrebare][$index_optiune], $este_corecta);
                }
            }
            DB::commit();
            }
            catch(Exception $e){
                DB::rollBack();
                throw $e;
            }



        }

        /*
            Metoda ajutatoare pentru a construi testul, inserand intai datele generale ale testului. Va returna
            id-ul testului creat, care va fi folosit pentru a lega intrebarile de testul respectiv.
        */
        
        public function insertTest($lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim){
            $insertTestQuery = "INSERT INTO teste (id_lectie, premiu, timp_limita, punctaj_minim, punctaj_maxim)
                                                VALUES (?, ?, ?, ?, ?)";
            $parameters = [$lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim];
            DB::execute($insertTestQuery, $parameters);
            return DB::lastInsertId();
        }
        
        /*
            Metoda ajutatoare pentru a insera intrebarile unui test, legandu-le de testul creat anterior. Va returna
            id-ul intrebarii create, care va fi folosit pentru a lega optiunile de intrebare.
        */

        public function insertQuestionsIntoTest($test_id, $text_intrebare, $img, $alegeri_multiple, $punctaj_intrebare){
            $insertQuestionQuery = "INSERT INTO intrebare (id_test, textul_intrebarii, imagine_asociata, alegeri_multiple, punctaj)
                                                    VALUES (?, ?, ?, ?, ?)";
            $parameters = [$test_id, $text_intrebare, $img, $alegeri_multiple, $punctaj_intrebare];
            DB::execute($insertQuestionQuery, $parameters);
            return DB::lastInsertId();
            
        }

        /*
            Metoda ajutatoare pentru a insera optiunile unei intrebari, legandu-le de intrebarea cu care sunt 
            asociate.
        */

        public function insertQuestionsOptionsIntoQuestions($question_id, $text_optiune, $este_corecta){
            $insertOptionQuery = "INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta)
                                                        VALUES (?, ?, ?)";
            $parameters = [$question_id, $text_optiune, $este_corecta];
            DB::execute($insertOptionQuery, $parameters);
            return DB::lastInsertId();
        }

        /*
            Metoda pentru a valida datele primite de la formularul de creare test. Aceasta va verifica daca datele 
            respecta o serie de reguli prestabilite, cum ar fi: numarul minim de intrebari, punctajul maxim permis, 
            timpul limita minim etc. Daca datele sunt valide, va returna un mesaj de succes, altfel va returna un 
            mesaj de eroare specific problemei intalnite.

            Aceste reguli pot fi configurate in clasa Config, pentru a permite o ajustare usoara a acestora fara 
            a fi nevoie de modificari in codul sursa.

        */


        public function verifyTestData($data, $session_user){
            $timp_limita = $data['timp_limita'];
            $punctaj_maxim = $data['punctaj_maxim'];
            $punctaj_minim = $data['punctaj_minim'];
            $nr_intrebari = count($data['intrebari']);
            $punctaj_intrebare = $data['punctaj_intrebare'];
            $optiuni = $data['optiuni'];
            $lectie = $data['lectie'];
            $alegeri = $data['alegeri'];
            $valoare_adevar = $data['valoare_adevar'];

            $message = '';
            $success = false;

            $lessonExists = $this->getLessonIfAuthor($lectie, $session_user) ?? 0;

            if(!$lessonExists){
                $message = 'Lectie invalida!';
                
                return ['message' => $message, 'success' => $success];
            }

            if($timp_limita < Config::TIMP_LIMITA_MINIM){
                $message =  'Timpul limita pentru un test este de cel putin '. Config::TIMP_LIMITA_MINIM. ' secunde!';
                return ['message' => $message, 'success' => $success];
            }
            if($punctaj_minim < Config::PUNCTAJ_MINIM_TRECERE){
                $message = 'Un test necesita cel putin '. Config::PUNCTAJ_MINIM_TRECERE. ' puncte pentru trecere!';
                return ['message' => $message, 'success' => $success];
            }
            if($punctaj_maxim > Config::PUNCTAJ_MAXIM_TEST || $punctaj_maxim < Config::PUNCTAJ_MINIM_TEST){
                
                $message ='Un test poate avea intre '. Config::PUNCTAJ_MINIM_TEST. ' si '. Config::PUNCTAJ_MAXIM_TEST . ' puncte!';        
                return ['message' => $message, 'success' => $success];
            }
            if($punctaj_minim > $punctaj_maxim){
                $message = 'Pragul minim de trecere nu poate fi mai mare de numarul maxim de puncte!';
                return ['message' => $message, 'success' => $success];
            }
            if($nr_intrebari < Config::NUMAR_MINIM_INTREBARI){
                $message = 'Un test necesita cel putin '. Config::NUMAR_MINIM_INTREBARI. ' intrebari!';
                return ['message' => $message, 'success' => $success];
            }

            $sumPunctaj = 0;
            for($index_intrebare=0;$index_intrebare<$nr_intrebari;$index_intrebare++){
                $sumPunctaj += $punctaj_intrebare[$index_intrebare] ?? 0;
                $optiuniIntrebare = $optiuni[$index_intrebare] ?? [];
                if(count($optiuniIntrebare)<Config::NUMAR_MINIM_OPTIUNI){
                    $message = 'Toate intrebarile necesita cel putin '. Config::NUMAR_MINIM_OPTIUNI .' optiuni!';

                    return ['message' => $message, 'success' => $success];
                }
                $alegeri_multiple = isset($alegeri[$index_intrebare]) ? 1 : 0;
                $countCorrectOptions = 0;
                for($index_optiune=0;$index_optiune<count($optiuniIntrebare);$index_optiune++){
                    if(isset($valoare_adevar[$index_intrebare][$index_optiune])){
                        $countCorrectOptions++;
                    }
                    if(!$alegeri_multiple && $countCorrectOptions>1){
                         $message = 'Intrebarea ' . $index_intrebare+1 . ' nu suporta alegeri multiple!';
                         return ['message' => $message, 'success' => $success];
                    }
                }
                if($countCorrectOptions==0){
                    $message = 'Intrebarea ' . $index_intrebare+1 . ' necesita cel putin un raspuns corect!';
                    return ['message' => $message, 'success' => $success];
                }

            }

            if($sumPunctaj != $punctaj_maxim){
                $message = 'Suma punctelor tututor intrebarilor trebuie sa fie '. $punctaj_maxim .
                '; Suma actuala este '. $sumPunctaj .'';
                
                return ['message' => $message, 'success' => $success];
            }

            $success = true;

            return ['message' => $message, 'success' => $success];
        }

    
    /*

        Functie pentru a prelua datele necesare pentru previzualizarea testului, pe baza datelor introduse in 
        formular. Aceste date vor fi returnate ca raspuns JSON, care va fi folosit pentru a afisa o previzualizare a
        testului in interfata utilizatorului, inainte de a-l salva definitiv.

    */


    public function getTestData(){
        $lectie = $_POST['lectie'] ?? 0;
        $timp_limita = $_POST['timp_limita'];
        $punctaj_maxim = $_POST['punctaj_maxim'];
        $punctaj_minim = $_POST['punctaj_minim'];
        


        $intrebari = $_POST['intrebari'] ?? [];      
        $valoare_adevar = $_POST['valoare_adevar'] ?? [];
        $alegeri = $_POST['alegeri'] ?? [];
        $punctaj_intrebare = $_POST['punctaj_intrebare'] ?? [];

        $optiuni = $_POST['optiuni'] ?? [];

        
        /*
            Preia imaginea asociata premiului, daca aceasta a fost incarcata, si o salveaza in folderul corespunzator,
            returnand calea acesteia pentru a fi stocata in baza de date.

            Prima data se verifica daca premiul exista, nu a intampinat erori la upload si daca fisierul nu este gol.
            Preia apoi extensia fisierului si o converteste la litere mici pentru a asigura consistenta.
            Apoi se verifica daca extensia fisierului este una dintre cele acceptate (jpg, jpeg, png, webp).
            Daca toate aceste conditii sunt indeplinite, fisierul este mutat in folderul "images/premii/" cu un nume
            unic generat, iar calea acestuia este returnata pentru a fi stocata in baza de date.



        */

        $premiu = null;
        if(isset($_FILES['premiu']) && $_FILES['premiu']['error'] === 0 && $_FILES['premiu']['size'] > 0){
            $extensie = strtolower(pathinfo($_FILES['premiu']['name'], PATHINFO_EXTENSION)); 
            if(in_array($extensie, ['jpg','jpeg','png','webp'])){ 
                $nume = uniqid() . '.' . $extensie; 
                $premiu = 'images/premii/' . $nume;  
                move_uploaded_file($_FILES['premiu']['tmp_name'], $premiu); 
            }
        }

        /*

            Preia imaginile asociate intrebarilor, daca acestea au fost incarcate, si le salveaza in folderul 
            corespunzator, returnand calea acestora pentru a fi stocata in baza de date.

            Se va verifica integritatea imaginilor asociate intrebarilor, daca acestea au fost incarcate fara erori
            si daca nu sunt goale. Mai apoi se preia extensia, iar daca aceasta este valida, imaginea este salvata
            in folderul "images/teste/" cu un nume unic generat, iar calea acesteia este stocata pentru a fi 
            returnata si stocata in baza de date.

        */

        $imagini_salvate = [];
        for($index_intrebare=0;$index_intrebare<count($intrebari);$index_intrebare++){
            if(!isset($_FILES['imagine_asociata']['error'][$index_intrebare])){
                $imagini_salvate[$index_intrebare] = null;
                continue;
            }

            $error = $_FILES['imagine_asociata']['error'][$index_intrebare];
            $size = $_FILES['imagine_asociata']['size'][$index_intrebare];
            if($error == 0 && $size >0){
                $extensie = strtolower(pathinfo($_FILES['imagine_asociata']['name'][$index_intrebare], PATHINFO_EXTENSION));
                if(in_array($extensie, ['jpg','jpeg','png','webp'])){ // daca e din astea pe care le acceptamn noi
                    $nume = uniqid() . '.' . $extensie; // genereaza un numeunic.extensie
                    $cale = 'images/teste/' . $nume;  // pune calea
                    move_uploaded_file($_FILES['imagine_asociata']['tmp_name'][$index_intrebare], $cale); // si muta fisierul in folder
                    $imagini_salvate[$index_intrebare] = $cale;
                }
                else{ $imagini_salvate[$index_intrebare] = null; }
            }
            else{
                $imagini_salvate[$index_intrebare] = null;
            }
        }

        return [
            'lectie' => $lectie,
            'timp_limita' => $timp_limita,
            'punctaj_maxim' => $punctaj_maxim,
            'punctaj_minim' => $punctaj_minim,
            'intrebari' => $intrebari,
            'valoare_adevar' => $valoare_adevar,
            'alegeri' => $alegeri,
            'punctaj_intrebare' => $punctaj_intrebare,
            'optiuni' => $optiuni,
            'premiu' => $premiu,
            'imagini_salvate' => $imagini_salvate
        ];
    }

    /*
        Metoda pentru a prelua datele din formularul de creere de teste, pentru a le trimite catre previzualizare.
        Aceasta metoda va prelua aceleasi date ca si metoda getTestData, dar nu va include logica de validare a acestora,
        pentru a permite afisarea unei previzualizari cat mai fidele a testului creat de utilizator,
        chiar daca datele introduse nu respecta toate regulile impuse pentru crearea unui test valid.
        Aceste date vor fi returnate ca raspuns JSON, care va fi folosit pentru a afisa o previzualizare a testului in
        interfata utilizatorului, inainte de a-l salva definitiv.

    */

    public function getPreviewData() {
        $intrebari = $_POST['intrebari'] ?? [];
        $imagini_preview = $this->createImagePreview(count($intrebari));
        $lectie = filter_var($_POST['lectie'] ?? 0, FILTER_VALIDATE_INT);
        $lectie = $lectie === false ? 0 : $lectie;

        return [
            'lectie' => $lectie,
            'lectie_slug' => (new LectieModel())->getLessonSlug($lectie), 
            'timp_limita' => $_POST['timp_limita'] ?? '',
            'punctaj_maxim' => $_POST['punctaj_maxim'] ?? '',
            'punctaj_minim' => $_POST['punctaj_minim'] ?? '',
            'intrebari' => $intrebari,
            'valoare_adevar' => $_POST['valoare_adevar'] ?? [],
            'alegeri' => $_POST['alegeri'] ?? [],
            'punctaj_intrebare' => $_POST['punctaj_intrebare'] ?? [],
            'optiuni' => $_POST['optiuni'] ?? [],
            'imagine_asociata' => $imagini_preview,
            'premiu' => $_POST['premiu_preview'] ?? ''
        ];
    }

    /*

        Metoda ajutatoare, pentru a construi previzualizarea imaginilor asociate intrebarilor.

    */

    private function createImagePreview($question_count){
        $imagini_preview = [];
        for($index_intrebare = 0; $index_intrebare<$question_count; $index_intrebare++){
            $imagini_preview[$index_intrebare] = $_POST['img_preview_'.$index_intrebare] ?? '';
        }
        return $imagini_preview;
    }


    /*
        Metoda deprecatata. Inainte, metoda era folosita pentru a reincarca continutul paginii la fiecare submit,
        in caz ca aveau loc erori. Eventual s-a renuntat la acest mod de lucru, in favoarea unei abordari mai
        flexibile, prin intermediul javascript-ului, care permite actualizarea dinamica a continutului paginii.
    
        Initial, prelua datele din formular si le verifica corectitudinea. Daca nu respecta standardele impuse, ele 
        erau resetate. Era folosit pentru resetarea datelor din formular in caz de erori, pentru a obliga
        utilizatorul sa le corecteze. 
    */

    public function getFormData(){
        $data = $this->getPreviewData();
        $punctaj_maxim =  $_POST['punctaj_maxim'] <= Config::PUNCTAJ_MAXIM_TEST 
                                && $_POST['punctaj_maxim'] >= Config::PUNCTAJ_MINIM_TEST ? $_POST['punctaj_maxim'] : '';
        $data['punctaj_maxim'] = $punctaj_maxim;
        $data['punctaj_minim'] = $_POST['punctaj_minim'] >= Config::PUNCTAJ_MINIM_TRECERE && $_POST['punctaj_minim'] <= $punctaj_maxim
                                ? $_POST['punctaj_minim'] : '';
        $data['timp_limita'] = $_POST['timp_limita'] >= Config::TIMP_LIMITA_MINIM ? $_POST['timp_limita'] : '';

        return $data;

    }



}




