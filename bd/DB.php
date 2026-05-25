<?php
    require_once __DIR__ . '/db.config.php';

    class DB {
        private static $conexiune = null;

        // returneaza conexiune
        private static function getConnection() {
            if( DB::$conexiune == null) {
                DB::$conexiune = new PDO(
                    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
                    DB_USER, DB_PASS,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
            }
            return DB::$conexiune;
        }

        //executa un query si returneaza toate rezultatele
        public static function getData($query, $params = []) {
            $stmt = DB::getConnection()->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // executa un query si returneaza un singur rezultat
        public static function getRow($query, $params = []) {
            $stmt = DB::getConnection()->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // executa un query fara sa returneze rezultate
        public static function execute($query, $params = []) {
            $stmt = DB::getConnection()->prepare($query);
            $stmt->execute($params);
        }

        // returneaza id ul ultimului insert
        public static function lastInsertId() {
            return DB::getConnection()->lastInsertId();
        }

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

