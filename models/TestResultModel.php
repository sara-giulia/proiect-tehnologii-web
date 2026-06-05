<?php
    class TestResultModel{
        public function __construct(){}

        /*
            Returneaza toate date necesare pentru randarea paginii cu rezultatul final. Scorul final este preluat direct din tabela de
            progres, unde a fost calculat direct anterior, daca acesta a fost contorizat.

        */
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
                    l.slug AS slug_lectie,
                    p.scor AS punctaj_final
                FROM test_attempt ta
                JOIN teste t ON ta.id_test = t.id
                JOIN lectii l ON t.id_lectie = l.id
                LEFT JOIN progres p ON p.id_lectie = l.id AND p.id_utilizator = ta.id_utilizator
                WHERE ta.id = ? AND ta.id_utilizator = ?';
            return DB::getRow($queryGetResult, [$attempt_id, $user_id]);
        }

    // Returneaza path-ul catre premiul asociat testului.
    public function getPrizePath($attempt_id) {
        $queryGetPrizePathQuery = 
            'SELECT t.premiu AS prize_path 
             FROM test_attempt ta 
             JOIN teste t ON ta.id_test = t.id
             WHERE ta.id = ?';
        return DB::getRow($queryGetPrizePathQuery, [$attempt_id])['prize_path'];
    }
    
    //Verifica daca un test attempt apartine unui apelant
    public function isAttemptOwner($attempt_id, $user_id){
        $queryAttemptOwner = 'SELECT * FROM test_attempt 
                              WHERE id = ? 
                              AND id_utilizator = ?';
        return DB::getRow($queryAttemptOwner, [$attempt_id, $user_id]) !== null;

    }



    }
