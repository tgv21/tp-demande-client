<?php

require_once __DIR__ . '/migration/TournamentMigration.php';
require_once __DIR__ . '/migration/UserMigration.php';
require_once __DIR__ . '/migration/InscriptionMigration.php';

class Database{

    private static ?Database $instance = null;
    private PDO $pdo;

    public static function getInstance(): Database{
        if(self::$instance === null){
            self::$instance = new Database();
            self::$instance->initDatabase();
            
        }
        return self::$instance;
    }

    private function __construct(){
        $this->pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
    }

    private function initDatabase(){
        TournamentMigration::initRepository($this->pdo);
        UserMigration::initRepository($this->pdo);
        InscriptionMigration::initRepository($this->pdo);
    }

    public function getPDO(): PDO{
        return $this->pdo;
    }
}