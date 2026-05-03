<?php

require_once __DIR__ . '/Repository.php';
require_once __DIR__ . '/../entity/Tournament.php';
require_once __DIR__ . '/../entity/User.php';
require_once __DIR__ . '/../entity/Inscription.php';

class InscriptionRepository extends Repository{

    public function isRegistered(string $userEmail, int $tournamentId): bool{
        
        $stmt = $this->pdo->prepare("
            SELECT 1 FROM inscriptions
            WHERE user_email = :email AND
            tournament_id = :id
        ");

        $stmt->bindValue(':email', $userEmail);
        $stmt->bindValue(':id', $tournamentId);

        $stmt->execute();

        return (bool) $stmt->fetchColumn();
    }

    public function register(string $userEmail, int $tournamentId): void{
        
        $stmt = $this->pdo->prepare("
            INSERT INTO inscriptions (user_email, tournament_id)
            VALUES (:email, :id)
        ");

        $stmt->bindValue(':email', $userEmail);
        $stmt->bindValue(':id', $tournamentId);

        $stmt->execute();
    }

    public function unregister(string $userEmail, int $tournamentId): void{

        $stmt = $this->pdo->prepare("
            DELETE FROM inscriptions
            WHERE user_email = :email AND
            tournament_id = :id
        ");

        $stmt->bindValue(':email', $userEmail);
        $stmt->bindValue(':id', $tournamentId);

        $stmt->execute();
    }

    public function getInscriptionsFromTournament(string $tournamentId): array{
        
        $stmt = $this->pdo->prepare("
            SELECT * FROM inscriptions WHERE tournament_id = :id
        ");

        $stmt->bindValue('id', $tournamentId);

        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $inscriptions = [];

        foreach($rows as $row){
            $inscriptions[] = new Inscription($row['user_email'], $row['tournament_id']);
        }

        return $inscriptions;
    }
}