<?php

    require_once(dirname(__FILE__) ."/../bd/DB.php");
    class TestModel{
        public function getLectii(){
            $query = "SELECT id, titlu from lectii WHERE id_autor = ?";
            $params = [$_SESSION['user_id']];
            return DB::getData($query, $params);
        }



        public function verifyTestData($timp_limita, $punctaj_maxim, $punctaj_minim, $nr_intrebari, $punctaj_intrebare, $optiuni, $lectie, $session_user){
            if($timp_limita < Config::TIMP_LIMITA_MINIM){
                echo '<span style="color: red;">Timpul limita pentru un test este de cel putin '. Config::TIMP_LIMITA_MINIM. ' secunde!</span>';
                return false;
            }
            if($punctaj_minim < Config::PUNCTAJ_MINIM_TRECERE){
                echo '<span style="color: red;">Un test necesita cel putin '. Config::PUNCTAJ_MINIM_TRECERE. ' puncte pentru trecere!</span>';
                return false;
            }
            if($punctaj_maxim > Config::PUNCTAJ_MAXIM_TEST || $punctaj_maxim < Config::PUNCTAJ_MINIM_TEST){
                echo '<span style="color: red;">Un test poate avea intre '. Config::PUNCTAJ_MINIM_TEST. ' si '. Config::PUNCTAJ_MAXIM_TEST . ' puncte!</span>';
                return false;
            }
            if($punctaj_minim > $punctaj_maxim){
                echo '<span style="color: red;">Pragul minim de trecere nu poate fi mai mare de numarul maxim de puncte!</span>';
            }
            if($nr_intrebari < Config::NUMAR_MINIM_INTREBARI){
                echo '<span style="color: red;">Un test necesita cel putin '. Config::NUMAR_MINIM_INTREBARI. ' intrebari!</span>';
                return false;
            }

            $sumPunctaj = 0;
            for($i=0;$i<$nr_intrebari;$i++){
                $sumPunctaj += $punctaj_intrebare[$i] ?? 0;
                $optiuniIntrebare = $optiuni[$i] ?? [];
                if(count($optiuniIntrebare)<Config::NUMAR_MINIM_OPTIUNI){
                    echo '<span style="color: red;">Toate intrebarile necesita cel putin '. Config::NUMAR_MINIM_OPTIUNI .' optiuni!</span>';
                    return false;
                }
            }

            if($sumPunctaj != $punctaj_maxim){
                echo '<span style="color: red;">Suma punctelor tututor intrebarilor trebuie sa fie '. $punctaj_maxim .
                '; Suma actuala este '. $sumPunctaj .'</span>';
                return false;
            }

            $queryLessonExists = "SELECT * FROM lectii WHERE id_autor = ? AND id = ?";
            $lessonExistsParam = [$session_user, $lectie];

            $count = DB::getRow($queryLessonExists, $lessonExistsParam) ?? 0;

            if($count == 0){
                echo '<span style="color: red;">Doar autorul lectiei ii poate asocia un test!</span>';
                return false;
            }

            return true;
        }

    }
