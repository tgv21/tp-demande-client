<?php

require_once __DIR__ . '/Repository.php';
require_once __DIR__ . '/../entity/Tournament.php';

class TournamentRepository extends Repository{

    public function getAllTournaments(): array{

        $stmt = $this->pdo->query("SELECT * FROM tournaments");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $tournaments = [];
        foreach($rows as $row){
            $tournaments[] = new Tournament(
                $row['id'],
                $row['name'],
                $row['date'],
                $row['max_players'],
                $row['image'],
                $row['description']
            );
        }

        return $tournaments;
    }

    public function getTournamentFromId(int $id){
        $stmt = $this->pdo->prepare("SELECT * from tournaments WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $tournament = null;
        foreach($rows as $row){
            $tournament = new Tournament(
                $row['id'],
                $row['name'],
                $row['date'],
                $row['max_players'],
                $row['image'],
                $row['description']
            );
        }

        return $tournament;
    }

    public function insertTournament(Tournament $tournament): void{
        $stmt = $this->pdo->prepare("
            INSERT INTO tournaments(name, date, max_players, image, description) 
            VALUES (:name, :date, :max_players, :image, :description)
        ");

        $stmt->bindValue(':name', $tournament->getName());
        $stmt->bindValue(':date', $tournament->getDate());
        $stmt->bindValue(':max_players', $tournament->getMaxPlayers());
        $stmt->bindValue(':image', $tournament->getImage());
        $stmt->bindValue(':description', $tournament->getDescription());

        $stmt->execute();
    }
}