<?php

require_once __DIR__ . '/Migration.php';

class TournamentMigration implements Migration{

    public static function initRepository(PDO $pdo): void{
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS tournaments(
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                date TEXT,
                max_players INTEGER CHECK(max_players >= 0),
                image TEXT,
                description TEXT
            );
        ");

        //REQUETE POUR METTRE LES TOURNOIS DE TEST
        /*
        $pdo->exec("INSERT INTO tournaments (name, date, max_players, image, description) VALUES 
                    ('LoL : La Faille de l''Exam', '2026-03-14', 8, 'lol_cover.webp', 'Tournoi de lol'),
                    ('Mario Kart : GP du CROUS', '2026-03-20', 32, 'mario_kart.webp', 'Tournoi de mk'),
                    ('CS2 : Rush B(ibliothèque)', '2026-04-02', 16, 'cs2.webp', 'Tournoi de CS2'),
                    ('Smash Bros : Baston Générale', '2026-04-10', 64, 'ssbu.webp', 'Tournoi de SSBU'),
                    ('FC 25 : Tournoi Inter-Promo', '2026-04-18', 20, 'fc25.webp', 'Tournoi de fifa'),
                    ('Rocket League : Fly & Cry', '2026-05-25', 12, 'rocket_league.webp', 'Tournoi de Rocket League');
        ");
        */
    }
}