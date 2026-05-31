<?php
    // Incarca credentialele BD (DB_HOST, DB_NAME, DB_USER, DB_PASS)
    require_once __DIR__ . '/db.config.php';

    // Wrapper static peste PDO - toate modelele il folosesc pentru a vorbi cu BD
    // Pattern Singleton: o singura conexiune per request, reutilizata la toate query-urile
    class DB {
        // Conexiunea PDO cache-uita (null pana la primul query)
        private static $conexiune = null;

        // Returneaza conexiunea PDO; o creeaza prima data, apoi o reutilizeaza (singleton)
        private static function getConnection() {
            if( DB::$conexiune == null) {
                DB::$conexiune = new PDO(
                    // DSN: driver + host + numele BD + charset
                    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
                    DB_USER, DB_PASS,
                    // ATTR_ERRMODE = EXCEPTION: erorile SQL arunca PDOException (nu silentios false)
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
            }
            return DB::$conexiune;
        }

        // Executa un SELECT si returneaza TOATE randurile ca array asociativ
        // $params - parametri pentru prepared statement (protectie SQL Injection)
        // Exemplu: DB::getData("SELECT * FROM lectii WHERE id_categorie = ?", [5])
        public static function getData($query, $params = []) {
            $stmt = DB::getConnection()->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Executa un SELECT si returneaza UN SINGUR rand ca array asociativ
        // Returneaza false daca nu exista randuri
        // Exemplu: DB::getRow("SELECT * FROM utilizatori WHERE id = ?", [1])
        public static function getRow($query, $params = []) {
            $stmt = DB::getConnection()->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Executa un query care nu returneaza date (INSERT, UPDATE, DELETE)
        // Exemplu: DB::execute("UPDATE lectii SET titlu = ? WHERE id = ?", ['Nou', 5])
        public static function execute($query, $params = []) {
            $stmt = DB::getConnection()->prepare($query);
            $stmt->execute($params);
        }

        // Returneaza ID-ul auto-generat dupa ultimul INSERT (AUTO_INCREMENT)
        // Folosit cand inserezi intr-o tabela cu cheie primara generata automat
        public static function lastInsertId() {
            return DB::getConnection()->lastInsertId();
        }

        // === Tranzactii ===
        // Grupeaza mai multe query-uri: TOATE reusesc sau NICIUNUL nu se aplica
        // Pattern: beginTransaction -> query-uri -> commit (succes) sau rollBack (eroare)

        public static function beginTransaction() {
            DB::getConnection()->beginTransaction();
        }
        public static function commit() {
            DB::getConnection()->commit();
        }
        public static function rollBack() {
            DB::getConnection()->rollBack();
        }


    }

