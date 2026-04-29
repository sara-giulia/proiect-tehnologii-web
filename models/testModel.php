<?php

class TestModel{

    
    public function __construct(){
    }
    public function getTestId(){
        if(!isset($_GET['id'])) {
            header("Location: index.php");
            exit();
        }
        return (int) $_GET['id'];
    }

    public function userFirstTest($test, $user){
        $verifyQuery = 'SELECT COUNT(*) FROM test_attempt ta WHERE ta.id_test = ? AND ta.id_utilizator = ?';
        $count = DB::getRow($verifyQuery, [$test, $user]) ?? 0;
        return $count==0;
    }

    public function getTestData($test){
        $getQuestionsQuery = 'SELECT * FROM intrebare WHERE id_test = ?';
        $getOptionQuery = 'SELECT * FROM optiuni_intrebare WHERE id_intrebare = ?';
        $testQuery = 'SELECT * FROM teste WHERE id = ?';
        $questions = DB::getData($getQuestionsQuery, $test);
        $test_data = DB::getData($testQuery, $test);
        
        foreach($questions as &$question){  //Ia o referinta catre fiecare obiect de tip intrebare, pentru a se asigura ca atunci
                                            // cand preluam datele din questions, ele sa fie deja modificate corespunzator
            $options = DB::getData($getOptionQuery, $question['id']);
            $question['option-field'] = $options;
        }

        $test_data['question-field'] = $questions;

        return $test_data;
    }


}