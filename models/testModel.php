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
            return $test_attempt;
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


}