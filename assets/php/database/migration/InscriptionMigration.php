<?php

require_once __DIR__ . '/Migration.php';

class InscriptionMigration implements Migration{

    public static function initRepository(PDO $pdo): void{
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS inscriptions(
                user_email string NOT NULL,
                tournament_id INTEGER NOT NULL,

                PRIMARY KEY(user_email, tournament_id),

                FOREIGN KEY (user_email) REFERENCES users(email) ON DELETE CASCADE,
                FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE
            );
        ");
    }
}