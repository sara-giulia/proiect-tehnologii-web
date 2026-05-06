<?php

    require_once(dirname(__FILE__) ."/../bd/DB.php");
    class CreateTestModel{
        public function getLectii(){
            $query = "SELECT id, titlu from lectii WHERE id_autor = ?";
            $params = [$_SESSION['user_id']];
            return DB::getData($query, $params);
        }


        public function createFullTest($lectie,
                                        $premiu,
                                        $timp_limita,
                                         $punctaj_minim,
                                          $punctaj_maxim,
                                           $intrebari,
                                            $valoare_adevar,
                                             $imagine_asociata,
                                              $alegeri,
                                              $punctaj_intrebare,
                                              $optiuni
                                              ){
            
            try{
            DB::beginTransaction();
            $test_id = $this->insertTest($lectie, $premiu, $timp_limita, $punctaj_minim, $punctaj_maxim);
            for($i=0;$i<count($intrebari);$i++){
                $alegeri_multiple = isset($alegeri[$i]) ? 1 : 0;
                $img = $imagine_asociata[$i] ?? null;
                $question_id = $this->insertQuestionsIntoTest($test_id, $intrebari[$i], $img, $alegeri_multiple, $punctaj_intrebare[$i]);

                for($j=0;$j<count($optiuni[$i]);$j++){
                    $este_corecta = isset($valoare_adevar[$i][$j]) ? 1 : 0;
                    $this->insertQuestionsOptionsIntoQuestions($question_id, $optiuni[$i][$j], $este_corecta);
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


        public function verifyTestData($timp_limita, $punctaj_maxim, $punctaj_minim, $nr_intrebari, $punctaj_intrebare, $optiuni, $lectie, $session_user, $alegeri, $valoare_adevar){
            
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
            for($i=0;$i<$nr_intrebari;$i++){
                $sumPunctaj += $punctaj_intrebare[$i] ?? 0;
                $optiuniIntrebare = $optiuni[$i] ?? [];
                if(count($optiuniIntrebare)<Config::NUMAR_MINIM_OPTIUNI){
                    $message = 'Toate intrebarile necesita cel putin '. Config::NUMAR_MINIM_OPTIUNI .' optiuni!';
                    
                    return ['message' => $message, 'success' => $success];
                }
                $alegeri_multiple = isset($alegeri[$i]) ? 1 : 0;
                $countCorrectOptions = 0;
                for($j=0;$j<count($optiuniIntrebare);$j++){
                    if(isset($valoare_adevar[$i][$j])){
                        $countCorrectOptions++;
                    }
                    if(!$alegeri_multiple && $countCorrectOptions>1){
                         $message = 'Intrebarea ' . $i+1 . ' nu suporta alegeri multiple!';
                         return ['message' => $message, 'success' => $success];
                    }
                }
                if($countCorrectOptions==0){
                    $message = 'Intrebarea ' . $i+1 . ' necesita cel putin un raspuns corect!';
                    return ['message' => $message, 'success' => $success];
                }

            }

            if($sumPunctaj != $punctaj_maxim){
                $message = 'Suma punctelor tututor intrebarilor trebuie sa fie '. $punctaj_maxim .
                '; Suma actuala este '. $sumPunctaj .'';
                
                return ['message' => $message, 'success' => $success];
            }

            $queryLessonExists = "SELECT * FROM lectii WHERE id_autor = ? AND id = ?";
            $lessonExistsParam = [$session_user, $lectie];

            $count = DB::getRow($queryLessonExists, $lessonExistsParam) ?? 0;

            if($count == 0){
                $message = 'Doar autorul lectiei ii poate asocia un test!';
                
                return ['message' => $message, 'success' => $success];
            }

            $success = true;

            return ['message' => $message, 'success' => $success];
        }

    }
