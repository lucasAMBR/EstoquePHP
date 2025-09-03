<?php
namespace App\Core;

class Database {
    private $pdo;

    public function __construct(array $dbconfig) {
        $dsn = "mysql:host={$dbconfig['host']};dbname={$dbconfig['dbname']};charset={$dbconfig['charset']}";
        try {
            $this->pdo = new \PDO($dsn, $dbconfig['user'], $dbconfig['pass'], [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]);
        } catch(\PDOException $e) {
            // Em dev: mostrar erro. Em prod: logar e mostrar mensagem genérica.
            die('DB connection failed: ' . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->pdo;
    }
}
