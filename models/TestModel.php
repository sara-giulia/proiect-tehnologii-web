<?php

class TestModel{

    
    public function __construct(){
    }


        
    //Verifica daca testul asociat unui ID exista in baza de date
    public function testExistsById($test_id){
        $testExistsQuery = 'SELECT COUNT(*) as cnt FROM teste WHERE id = ?';
        $row = DB::getRow($testExistsQuery, [$test_id]) ?? 0;
        $count = $row['cnt'] ?? 0;

        return $count > 0;
    }

    /*
        Numele e putin misleading; Functia verifica daca utilizatorul a mai avut incercari de a da testul anterior si
        daca macar una a fost un test pe care l-a trecut. Utilizatorii au dreptul de a da teste pana le trec.

    */

    public function userFirstTest($test, $user){
        $verifyQuery = 'SELECT COUNT(*) as cnt FROM test_attempt ta 
                        WHERE ta.id_test = ? 
                        AND ta.id_utilizator = ? 
                        AND ta.attempt_status = ? 
                        AND ta.passed = 1';
        $row = DB::getRow($verifyQuery, [$test, $user, 'FINALIZAT']) ?? 0;
        $count = $row['cnt'] ?? 0;
        return $count===0;
    }

    //  Functia preia id-ul unui attempt de test la care utilizatorul a trecut.
    public function getCompletedAttemptId($test_id, $user_id) {
        $row = DB::getRow(
            "SELECT id FROM test_attempt 
                            WHERE id_test = ? 
                            AND id_utilizator = ? 
                            AND attempt_status = 'FINALIZAT' 
                            AND passed = 1",
            [$test_id, $user_id]
        );
        return $row ? $row['id'] : null;
    }

    /*
        Preia toate informatiile despre un test dat: intrebarile, optiunile si datele specifice testului in sine,
        precum pragul minim, punctajul maxim si timpul limita.

        Le construieste in asa fel incat sa poata fi transformate in JSON si sa fie trimise catre frontend

    */
    
    public function getTestData($test){
        $getQuestionsQuery = 'SELECT * FROM intrebare WHERE id_test = ? ORDER BY id';
        $getOptionQuery = 'SELECT * FROM optiuni_intrebare WHERE id_intrebare = ?';
        $testQuery = 'SELECT * FROM teste WHERE id = ?';
        $questions = DB::getData($getQuestionsQuery, [$test]);
        $test_data = DB::getRow($testQuery, [$test]);

        /* 
            Se vor adauga optiunile corespunzatoare direct in intrebare. Se face referinta catre intrebare pentru a
            modifica direct obiectul asociat

        */

        foreach($questions as &$question){  
            $options = DB::getData($getOptionQuery, [$question['id']]);
            $question['option-field'] = $options;
        }

        $test_data['question-field'] = $questions;

        return $test_data;
    }


    //  Preaia titlul lectiei asociat cu un test data. Utilizat de titlul ferestrei de pe broswer.
    public function getTestLesson($test){
        $getLessonTitleQuery = 'SELECT l.titlu FROM LECTII l JOIN TESTE t ON l.id = t.id_lectie WHERE t.id = ?';
        return DB::getRow($getLessonTitleQuery, [$test]);
    }

    // Verifca daca lectia asociata testului este o ciorna
    public function isLessonDraft($test){
        $draftQuery = 'SELECT status FROM lectii l 
                        JOIN teste t ON l.id = t.id_lectie
                        WHERE t.id = ?';
        $status = DB::getRow($draftQuery, [$test])['status'] ?? 'publicata';
        return $status == 'draft';
    }

    /* 
        Creaza un test attempt in baza de date si returneaza id-ul asociat acestuia. 
        Daca utilizatorul are deja un attempt in curs, metoda va returna id-ul attemptului respectiv.

    */
    public function startAttempt($test_id, $user_id){
        $lastAttemptQuery = 'SELECT id, attempt_status, passed 
                             FROM test_attempt 
                             WHERE id_test = ? 
                             AND id_utilizator = ? 
                             ORDER BY id DESC 
                             LIMIT 1';
        $existing = DB::getRow($lastAttemptQuery, [$test_id, $user_id]);

        if( $existing !== false && $existing !== null 
                                && $existing['attempt_status'] === 'IN_PROGRES'){ 

            return $existing['id'];
        }

        try{
            DB::beginTransaction();
            DB::execute(
                'INSERT INTO test_attempt (id_test, id_utilizator, attempt_status) VALUES(?, ?, ?)',
                [$test_id, $user_id, 'IN_PROGRES']
            );
            $id = DB::lastInsertId();
            DB::commit();
            return $id;
        }
        catch(Exception $exception){
            DB::rollBack();
            throw $exception;
        }
    }

    // Returneaza timpul la care un attempt a fost inceput
    public function getTestStart($test_attempt){
        $getTimeQuery = 'SELECT started_at FROM test_attempt where id = ?';
        return DB::getRow($getTimeQuery, [$test_attempt])['started_at'];
    }

    // Un check extra pentru a asigura validitatea unui test attempt
    public function verifyAttempt($test_attempt, $user){
        $verifyQuery = 'SELECT id FROM test_attempt ta WHERE ta.id = ? AND ta.id_utilizator = ?';
        $verification = DB::getRow($verifyQuery, [$test_attempt, $user]);
        return $verification!=null;
    }

    /*
        Numele e putin misleading; Functia preia datele brute din baza de date, asociate fiecarei intrebari, si le
        transforma intr-o structura usor de folosit de functia computeScore, pentru a calcula rezultatul obtinut de
        un utilizator in urma unei incercari.

    */
    public function getTestAttemptData($test_attempt, $alegeri){
        $questionDataQuery = 'SELECT q.id as id_intrebare, q.punctaj as scor,
                                     q.alegeri_multiple as isMultiChoice, 
                                     o.id as id_optiune,
                                     o.este_corecta as valoare_adevar
                                FROM intrebare q JOIN optiuni_intrebare o ON q.id = o.id_intrebare
                                WHERE q.id_test = ?
                                ORDER BY q.id, o.id'; 

        $getTestIdQuery = 'SELECT id_test FROM test_attempt WHERE id = ?';
        $test_id = DB::getRow($getTestIdQuery, [$test_attempt])['id_test'];
        $questionData = DB::getData($questionDataQuery, [$test_id]);


        $groupedQuestion = [];
        foreach($questionData as $question){
            $id_intrebare = $question['id_intrebare'];
            $groupedQuestion[$id_intrebare][] = [
                'scor' => $question['scor'],
                'id_optiune' => $question['id_optiune'],
                'valoare_adevar' => $question['valoare_adevar'],
                'isMultiChoice' => $question['isMultiChoice']
            ];
        }

        return [
            'groupedQuestions' => $groupedQuestion,
            'alegeri' => $alegeri 
             ];
    }

    // Returneaza pragul minim de trecere al unui test dat.
    public function getPassingScore($test_attempt){
        $getTestPassingScore = 'SELECT punctaj_minim FROM teste t 
                                JOIN test_attempt ta 
                                ON t.id = ta.id_test 
                                WHERE ta.id=?';
        return DB::getRow($getTestPassingScore, [$test_attempt])['punctaj_minim'];
    }

    /*
        Metoda helper specifica intrebarilor multichoice. Primeste ca parametri optiunile unei intrebari, id-ul 
        intrebarii si alegerile facute de catre utilizator in acel attempt.

        Pentru o intrebare cu alegeri multiple, raspunsul este considerat corect doar daca utilizatorul a selectat 
        exact optiunile corecte si nu a selectat nicio optiune gresita. Luam lista de optiuni alese de utilizator pentru intrebarea curenta, apoi parcurgem
        toate optiunile posibile ale intrebarii. Pentru fiecare optiune verificam daca id-ul ei se gaseste printre 
        alegerile utilizatorului. Daca optiunea este in lista, o marcam ca aleasa; altfel ramane nealeasa. 
        Apoi comparam aceasta stare cu valoarea din baza de date: valoare_adevar = 1 inseamna ca optiunea este corecta, 
        iar valoare_adevar = 0 inseamna ca nu trebuia aleasa. Daca exista macar o diferenta, raspunsul intreg devine 
        incorect.

    */

    public function computeMultiChoice($options, $id_intrebare, $alegeri){
        $corecta = true;
        $optiuni_alese = $alegeri[$id_intrebare] ?? [];

        foreach($options as $optiune){
            $optiune_aleasa = 0;

            foreach ($optiuni_alese as $id_ales) {
                if ($optiune['id_optiune'] == $id_ales) {
                    $optiune_aleasa = 1;
                    break;
                }
            }

            if($optiune['valoare_adevar']!=$optiune_aleasa){
                $corecta = false;
                break;
            }
        } 
        return $corecta;
    }

    /*
        Metoda helper specifica intrebarilor singlechoice. Primeste ca parametri optiunile unei intrebari si id-ul 
        optiunii alese de catre utilizator, daca aceasta exista. In caz contrar, raspunsul este considerat ca fiind 
        fals din prima

        Apoi intr-un loop ia fiecare optiune a intrebarii asociate, si verifica daca optiunea corecta are acelasi id
        cu varianta aleasa de utilizator. Daca da, raspunsul va fi considerat ca fiind corect, altfel va fi considerat
        ca fiind gresit.

    */

    public function computeSingleChoice($options, $optiune_aleasa){
        if($optiune_aleasa==0){
            return false;
        }
        foreach($options as $optiune){
            if($optiune['valoare_adevar']==1){
                if($optiune['id_optiune']==$optiune_aleasa){
                    return true;
                    
                }
                else{
                    return false;
                }
            }
        }
        return false;
    }


    /*

        Calculeaza scorul utilizatorului. Daca cel putin o alegere e gresita la intrebarile multichoice,
        intregul raspuns e considerat ca fiind gresit, asadar, nu exista punctaj partial.

    */

    public function computeScore($groupedQuestion, $alegeri){
        $score = 0;
        $id_intrebare = 0;

        foreach($groupedQuestion as $question => $options){
            $corecta = true;
            $isMultiChoice = $options[0]['isMultiChoice'];
            if($isMultiChoice){
                $corecta = $this->computeMultiChoice($options, $id_intrebare, $alegeri);
            }
            else{
                $optiune_aleasa = isset($alegeri[$id_intrebare][0]) ? $alegeri[$id_intrebare][0] : 0;
                $corecta = $this->computeSingleChoice($options, $optiune_aleasa);
            }
            $id_intrebare++;
            if($corecta){
                $score += $options[0]['scor'];
            }

        }
        return $score;
    }

    /* 
        Functia verifica daca timpul alocat testului a fost respectat, prevenind potentiale manipulari ale
        timer-ului din javascript. Orice test are o marja de eroare care poate fi configurata de cateva secunde,
        pentru a compensa eventualele cazuri in care apare lag la submiterea testului 

    */

    private function verifyIfTimePassed($test_attempt, $curent_time){
        $getTimesQuery= 'SELECT ta.started_at as time_start, t.timp_limita as timer FROM test_attempt ta
                         JOIN teste t ON ta.id_test = t.id 
                         WHERE ta.id = ?';
        $timeRows = DB::getRow($getTimesQuery, [$test_attempt]);
        $startTime = $timeRows['time_start'];
        $timer = $timeRows['timer'];
        if($startTime ==null){
            return true;
        }
            $timpLimitaPermis = date('Y-m-d H:i:s', strtotime($startTime) + $timer + Config::MARGINE_DE_EROARE_TIMP);
            return strtotime($timpLimitaPermis) < strtotime($curent_time);
    }

    /* 
        Functie safety check, care previnea manipularea rezultatelor in cazul in utilizatorul ar incerca
        cumva sa schimbe rezultatul dupa submit, in orice fel;

    */

    public function isAlreadyFinalizat($test_attempt){
        $safetyCheckQuery = 'SELECT * FROM test_attempt WHERE id = ? AND attempt_status = ?';
        $finalizat = DB::getRow($safetyCheckQuery, [$test_attempt, 'FINALIZAT']);
        return $finalizat!=null;
    }

    /* 
        Va actualiza progresul utilizatorului, in functie de rezultatele obtinute. Daca un utilizator a picat
        un test, scorul sau va fi considerat ca fiind 0, intrucat am decis ca testele picate sa nu fie punctate

        Daca un utilizator a picat acelasi teste de mai multe ori, dar l-a trecut, scorul final va primi o penalizare
        egala cu scorul obtinut impartit la numarul de incercari totale. Acesta lucru afecteaza strict scorul din 
        clasament, nu are un efect direct asupra scorului de trecere.

    */
    private function updateProgress($test_attempt, $curent_time, $scor, $passed){
        $getLessonQuery = 'SELECT l.id as lectie FROM test_attempt ta JOIN teste t on t.id = ta.id_test JOIN lectii l ON l.id = t.id_lectie
                            WHERE ta.id = ?';
        $lectie = DB::getRow($getLessonQuery, [$test_attempt])['lectie'];
        $insertQuery = 'INSERT INTO progres(id_utilizator, id_lectie, data_ultima_actualizare, scor, finalizat) VALUES (?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE data_ultima_actualizare = VALUES(data_ultima_actualizare), scor = VALUES(scor), finalizat = VALUES(finalizat)';
        $auth = getAuthUser();
        $penalty = $this->totalAttemptCount($test_attempt, $auth->user_id);
        try{
        DB::execute($insertQuery, [$auth->user_id ?? 0, $lectie, $curent_time, (int)($scor / $penalty), $passed]);
        }catch(Exception $e){
            DB::rollBack();
            throw $e;
        }

    }

    /*  
        Daca utilizatorul finalizeaza un test cu success, scorul va fi actualizat. Functia va face direct
        suma scorului din intregul istoric al progresului pe site asociat utilizatorului, pentru a preveni 
        potiale exploatari

    */

    private function updateUserScore(){
        $auth = getAuthUser();
        $getPointsQuery = 'SELECT SUM(scor) AS scor_user FROM progres WHERE id_utilizator = ?';
        $userScore = DB::getRow($getPointsQuery, [$auth->user_id ?? 0])['scor_user'] ?? 0;
        DB::beginTransaction();
        try{

            $updateScoreQuery = 'UPDATE utilizatori_normali
                                 SET puncte = ?
                                 WHERE id_utilizator = ?';
            DB::execute($updateScoreQuery, [$userScore, $auth->user_id ?? 0]);
            DB::commit();
        }catch(Exception $exception){
            DB::rollBack();
            throw $exception;
        }

    }

    //Returneaza numarul total de incercari asociate unui test date de un utilizator primit din parametru.
    public function totalAttemptCount($test_attempt, $user_id){
        $countQuery = 'SELECT COUNT(*) as cnt FROM test_attempt
                       WHERE id_test = (SELECT id_test FROM test_attempt WHERE id = ?)
                       AND id_utilizator = ?';
        $row = DB::getRow($countQuery, [$test_attempt, $user_id])['cnt'] ?? 1;
        return $row;
    }

    /*
        Calculeaza rezultatul final. Se face o verificare de siguranta ca test attemptul nu a fost deja
        finalizat inainte. Se verifica daca timpul limita a fost respectat, pentru a preveni eventualele fraude prin
        intermediul careia utilizatorul manipuleaza timerul din frontend. Se actualizeaza progresul utilizatorului
        si eventual scorul, daca acesta a trecut testul (nu se acorda punctaj utilizatorilor care pica testele)

    */

    public function computeResult($test_attempt, $passingScore, $score, $curent_time){
        if($this->isAlreadyFinalizat($test_attempt)){
            return false;
        }
        if($this->verifyIfTimePassed($test_attempt, $curent_time)){
            $score = 0;
        }
        DB::beginTransaction();
        $passed = $passingScore <= $score;
        try{
        $updateQuery = 'UPDATE test_attempt
                         SET score = ?,
                         passed = ?,
                         completed_at = ?,
                         attempt_status = ?
                         WHERE id = ?';
        }catch(Exception $exception){
            DB::rollBack();
            throw $exception;
        }

        $params = [$score, $passed, $curent_time, 'FINALIZAT', $test_attempt];
        DB::execute($updateQuery, $params);
        $progress_score = $score;
        if($passed==0){
            $progress_score = 0;
        }
        $this->updateProgress($test_attempt, $curent_time, $progress_score, $passed);
        DB::commit();
        if($passed){
            $this->updateUserScore();
        }
        return true;
    }


}
