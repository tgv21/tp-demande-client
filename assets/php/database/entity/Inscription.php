<?php

class Inscription{

    private string $email;
    private int $id;

    public function __construct(string $user_email, int $tournament_id){
        $this->email = $user_email;
        $this->id = $tournament_id;
    }

    public function getUserEmail(){
        return $this->email;
    }

    public function getTournamentId(){
        return $this->id;
    }
}