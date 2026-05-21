<?php
    class TestResultModel{
        public function __construct(){}
        public function getResult($attempt_id, $user_id) {
            return DB::getRow("
                SELECT 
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
                WHERE ta.id = ? AND ta.id_utilizator = ?
            ", [$attempt_id, $user_id]);
        }

    }
