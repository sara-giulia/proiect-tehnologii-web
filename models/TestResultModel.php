<?php
    class TestResultModel{
        public function __construct(){}
        public function getResult($attempt_id, $user_id) {
            $queryGetResult = 'SELECT 
                    ta.id,
                    ta.score,
                    ta.passed,
                    ta.completed_at,
                    ta.attempt_status,
                    t.punctaj_maxim,
                    t.punctaj_minim,
                    l.titlu AS lectie,
                    l.slug AS slug_lectie
                FROM test_attempt ta
                JOIN teste t ON ta.id_test = t.id
                JOIN lectii l ON t.id_lectie = l.id
                WHERE ta.id = ? AND ta.id_utilizator = ?';
            return DB::getRow($queryGetResult, [$attempt_id, $user_id]);
        }

    public function getPrizePath($attempt_id) {
        $queryGetPrizePathQuery = 
            'SELECT t.premiu AS prize_path 
             FROM test_attempt ta 
             JOIN teste t ON ta.id_test = t.id
             WHERE ta.id = ?';
        return DB::getRow($queryGetPrizePathQuery, [$attempt_id])['prize_path'];
    }   



    }
