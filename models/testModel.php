<?php

class TestModel{

    
    public function __construct(){
    }

    public function userFirstTest($test, $user){
        $verifyQuery = 'SELECT COUNT(*) as cnt FROM test_attempt ta WHERE ta.id_test = ? AND ta.id_utilizator = ? AND ta.attempt_status != ?';
        $row = DB::getRow($verifyQuery, [$test, $user, 'IN_PROGRES']) ?? 0;
        $count = $row['cnt'] ?? 0;
        return $count===0;
    }

    public function getTestData($test){
        $getQuestionsQuery = 'SELECT * FROM intrebare WHERE id_test = ?';
        $getOptionQuery = 'SELECT * FROM optiuni_intrebare WHERE id_intrebare = ?';
        $testQuery = 'SELECT * FROM teste WHERE id = ?';
        $questions = DB::getData($getQuestionsQuery, [$test]);
        $test_data = DB::getRow($testQuery, [$test]);
        
        foreach($questions as &$question){  //Ia o referinta catre fiecare obiect de tip intrebare, pentru a se asigura ca atunci
                                            // cand preluam datele din questions, ele sa fie deja modificate corespunzator
            $options = DB::getData($getOptionQuery, [$question['id']]);
            $question['option-field'] = $options;
        }

        $test_data['question-field'] = $questions;

        return $test_data;
    }

    public function getTestLesson($test){
        $getLessonTitleQuery = 'SELECT l.titlu FROM LECTII l JOIN TESTE t ON l.id = t.id_lectie WHERE t.id = ?';
        return DB::getRow($getLessonTitleQuery, [$test]);
    }

    public function startAttempt($test_id, $user_id){
        $startAttemptQuery = 'INSERT INTO test_attempt (id_test, id_utilizator, attempt_status) VALUES(?, ?, ?)';
        $verifyExistingAttempt = 'SELECT id FROM test_attempt ta WHERE ta.id_test = ? AND ta.id_utilizator = ?';
        $test_attempt = DB::getRow($verifyExistingAttempt, [$test_id, $user_id]);
        if($test_attempt!=null){
            return $test_attempt['id'];
        }
        try{
        DB::beginTransaction();
        DB::execute($startAttemptQuery, [$test_id, $user_id, 'IN_PROGRES']);
        $test_attempt = DB::lastInsertId();
        DB::commit();
        return $test_attempt;
        }
        catch(Exception $e){
            DB::rollBack();
            throw $e;
        }
    }

    public function verifyAttempt($test_attempt, $user){
        $verifyQuery = 'SELECT id FROM test_attempt ta WHERE ta.id = ? AND ta.id_utilizator = ?';
        $verification = DB::getRow($verifyQuery, [$test_attempt, $user]);
        return $verification!=null;
    }

    public function getTestAttemptData($test_attempt){
        $alegeri = $_POST['optiune_aleasa'];
        $questionDataQuery = 'SELECT q.id as id_intrebare, q.punctaj as scor, o.id as id_optiune, o.este_corecta as valoare_adevar
                                FROM intrebare q JOIN optiuni_intrebare o ON q.id = o.id_intrebare
                                WHERE q.id_test = ?'; 

        $getTestIdQuery = 'SELECT id_test FROM test_attempt WHERE id = ?';
        $test_id = DB::getRow($getTestIdQuery, [$test_attempt])['id_test'];
        $questionData = DB::getData($questionDataQuery, [$test_id]);

        
        var_dump($alegeri);
        //var_dump($questionData);

        $groupedQuestion = [];
        foreach($questionData as $question){
            $id_intrebare = $question['id_intrebare'];
            $groupedQuestion[$id_intrebare][] = [
                'scor' => $question['scor'],
                'id_optiune' => $question['id_optiune'],
                'valoare_adevar' => $question['valoare_adevar']
            ];
        }

        return [
            'groupedQuestions' => $groupedQuestion,
            'alegeri' => $alegeri 
             ];
    }

    public function getPassingScore($test_attempt){
        $getTestPassingScore = 'SELECT punctaj_minim FROM teste t JOIN test_attempt ta ON t.id = ta.id_test WHERE ta.id=?';
        return DB::getRow($getTestPassingScore, [$test_attempt])['punctaj_minim'];
    }

    public function computeScore($groupedQuestion, $alegeri){
        $score = 0;
        $id_intrebare = 0;
        var_dump($groupedQuestion);
        foreach($groupedQuestion as $question => $options){
            $id_optiune = 0;
            $corecta = true;
            foreach($options as $optiune){
                $optiune_aleasa = isset($alegeri[$id_intrebare][$id_optiune]) ? 1 : 0;
                echo 'Am ales: '. $optiune_aleasa. '<br>';
                if($optiune['valoare_adevar']!=$optiune_aleasa){
                    echo 'GRESIT! <br>';
                    $corecta = false;
                    break;
                }
                 echo 'CORRECT! <br>';
                 $id_optiune++;
            }
            $id_intrebare++;
            if($corecta){
                $score += $options[0]['scor'];
            }
            echo 'TOTAL: ' . $score . ' puncte <br>';
        }
        return $score;
    }

    public function isAlreadyFinalizat($test_attempt){
        $safetyCheckQuery = 'SELECT * FROM test_attempt WHERE id = ? AND attempt_status = ?';
        $finalizat = DB::getRow($safetyCheckQuery, [$test_attempt, 'FINALIZAT']);
        return $finalizat!=null;
    }

    public function computeResult($test_attempt, $passingScore, $score, $curent_time){
        if($this->isAlreadyFinalizat($test_attempt)){
            echo 'DEJA AI DAT TESTUL!';
            return;
        }
        $passed = $passingScore <= $score;
        $updateQuery = 'UPDATE test_attempt
                         SET score = ?,
                         passed = ?,
                         completed_at = ?,
                         attempt_status = ?
                         WHERE id = ?';

        $params = [$score, $passed, $curent_time, 'FINALIZAT', $test_attempt];
        DB::execute($updateQuery, $params);
        echo 'GATA!';
    }


}