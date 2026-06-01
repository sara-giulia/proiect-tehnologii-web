<?php

    require_once(dirname(__FILE__) ."/../bd/DB.php");
    class CreateTestModel{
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

        public function getLessonIfAuthor($lessonId, $userId){
            $query = "SELECT id, titlu from lectii l
                      WHERE id_autor = ? AND id = ?
                      AND id NOT IN
                      (SELECT l.id FROM lectii l 
                      JOIN teste t ON l.id = t.id_lectie)";
            $params = [$userId, $lessonId];
            return DB::getRow($query, $params);
        }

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
        
        public function insertTest($lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim){
            $insertTestQuery = "INSERT INTO teste (id_lectie, premiu, timp_limita, punctaj_minim, punctaj_maxim)
                                                VALUES (?, ?, ?, ?, ?)";
            $parameters = [$lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim];
            DB::execute($insertTestQuery, $parameters);
            return DB::lastInsertId();
        }

        public function insertQuestionsIntoTest($test_id, $text_intrebare, $img, $alegeri_multiple, $punctaj_intrebare){
            $insertQuestionQuery = "INSERT INTO intrebare (id_test, textul_intrebarii, imagine_asociata, alegeri_multiple, punctaj)
                                                    VALUES (?, ?, ?, ?, ?)";
            $parameters = [$test_id, $text_intrebare, $img, $alegeri_multiple, $punctaj_intrebare];
            DB::execute($insertQuestionQuery, $parameters);
            return DB::lastInsertId();
            
        }

        public function insertQuestionsOptionsIntoQuestions($question_id, $text_optiune, $este_corecta){
            $insertOptionQuery = "INSERT INTO optiuni_intrebare (id_intrebare, textul_optiunii, este_corecta)
                                                        VALUES (?, ?, ?)";
            $parameters = [$question_id, $text_optiune, $este_corecta];
            DB::execute($insertOptionQuery, $parameters);
            return DB::lastInsertId();
        }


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

            $lessonExists = $this->getLessonIfAuthor($lectie, $session_user) ?? 0;

            if(!$lessonExists){
                $message = 'Lectie invalida!';
                
                return ['message' => $message, 'success' => $success];
            }

            $success = true;

            return ['message' => $message, 'success' => $success];
        }


    public function getTestData(){
        $lectie = $_POST['lectie'];
        $timp_limita = $_POST['timp_limita'];
        $punctaj_maxim = $_POST['punctaj_maxim'];
        $punctaj_minim = $_POST['punctaj_minim'];
        


        $intrebari = $_POST['intrebari'] ?? [];      
        $valoare_adevar = $_POST['valoare_adevar'] ?? [];
        $alegeri = $_POST['alegeri'] ?? [];
        $punctaj_intrebare = $_POST['punctaj_intrebare'] ?? [];

        $optiuni = $_POST['optiuni'] ?? [];

            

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

        $imagini_salvate = [];
        for($index_intrebare=0;$index_intrebare<count($intrebari);$index_intrebare++){
            if(!isset($_FILES['imagine_asociata']['error'][$index_intrebare])){
                $imagini_salvate[$index_intrebare] = null;
                continue;
            }

            $error = $_FILES['imagine_asociata']['error'][$index_intrebare];
            $size = $_FILES['imagine_asociata']['size'][$index_intrebare];
            if($error == 0 && $size >0){
                $ext = strtolower(pathinfo($_FILES['imagine_asociata']['name'][$index_intrebare], PATHINFO_EXTENSION));
                if(in_array($ext, ['jpg','jpeg','png','webp'])){ // daca e din astea pe care le acceptamn noi
                    $nume = uniqid() . '.' . $ext; // genereaza un numeunic.extensie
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

    public function getPreviewData() {
        $intrebari = $_POST['intrebari'] ?? [];
        $imagini_preview = $this->createImagePreview(count($intrebari));

        return [
            'lectie' => $_POST['lectie'] ?? 0,
            'lectie_slug' => (new LectieModel())->getLessonSlug($_POST['lectie'] ?? 0), 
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

    private function createImagePreview($question_count){
        $imagini_preview = [];
        for($index_intrebare = 0; $index_intrebare<$question_count; $index_intrebare++){
            $imagini_preview[$index_intrebare] = $_POST['img_preview_'.$index_intrebare] ?? '';
        }
        return $imagini_preview;
    }


    /*
    Preia datele din formular si le verifica corectitudinea. Daca nu respecta standardele impuse, ele 
    vor fi resetate. Folosit pentru a preveni resetarea datelor la reincarcarea paginii atunci cand
    datele introduse sunt gresite 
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




