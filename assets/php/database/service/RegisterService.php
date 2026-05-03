<?php

require_once __DIR__ . "/../repository/InscriptionRepository.php";
require_once __DIR__ . "/../entity/User.php";

class RegisterService{

    private InscriptionRepository $inscriptionRepo;
    private TournamentRepository $tournamentRepo;

    public function __construct(InscriptionRepository $inscriptionRepo, TournamentRepository $tournamentRepo){
        $this->inscriptionRepo = $inscriptionRepo;
        $this->tournamentRepo = $tournamentRepo;
    }

    public function register(string $userEmail, int $tournamentId): void{

        if($this->inscriptionRepo->isRegistered($userEmail, $tournamentId)){
            throw new Exception('Cette équipe est déjà inscrite');
        }

        if(count($this->inscriptionRepo->getInscriptionsFromTournament($tournamentId)) >= $this->tournamentRepo->getTournamentFromId($tournamentId)->getMaxPlayers()){
            throw new Exception('Tournoi complet');
        }

        $this->inscriptionRepo->register($userEmail, $tournamentId);
    }

    public function unregister(string $userEmail, int $tournamentId): void{
        
        if (!$this->inscriptionRepo->isRegistered($userEmail, $tournamentId)) {
            throw new Exception("Cette équipe n'est pas inscrite");
        }

        $this->inscriptionRepo->unregister($userEmail, $tournamentId);
    }
}