<?php

require_once __DIR__ . '/Migration.php';

class UserMigration implements Migration{

    public static function initRepository(PDO $pdo): void{
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users(
                email TEXT NOT NULL UNIQUE,
                username TEXT NOT NULL,
                password TEXT NOT NULL,
                is_admin INTEGER NOT NULL CHECK(is_admin = 0 OR is_admin = 1)
            );
        ");
    }
}