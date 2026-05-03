<?php

require_once __DIR__ . "/../repository/UserRepository.php";
require_once __DIR__ . "/../entity/User.php";

class SignService{

    private UserRepository $userRepo;

    public function __construct(UserRepository $userRepo){
        $this->userRepo = $userRepo;
    }

    public function signup(string $email, string $username, string $password){

        if(strlen($email) > 99){
            throw new Exception("Le mail est trop long");
        }

        if(!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)){
            throw new Exception("Synthaxe mail non valide");
        }

        if($this->userRepo->doEmailExists($email)){
            throw new Exception("Un compte existe déjà pour ce mail");
        }

        if(strlen($username) > 49 || strlen($username) < 4){
            throw new Exception("Longueur du pseudo non valide");
        }

        if(strlen($password) > 49){
            throw new Exception("Longueur du mot de passe non valide");
        }

        $user = new User($email, $username, UserRepository::hash($password), false);
        
        $this->userRepo->insertUser($user);
    }

    public function signin(string $email, string $password): User{

        if(!($this->userRepo->doEmailExists($email))){
            throw new Exception("Aucun compte avec ce mail n'existe");
        }

        $user = $this->userRepo->getUserFromEmail($email);

        if(!password_verify($password, $user->getPassword())){
            throw new Exception("Le mot de passe n'est pas valide pour ce compte");
        }

        return $user;
    }
}