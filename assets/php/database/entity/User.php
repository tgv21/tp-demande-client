<?php

class User{

    private string $email;
    private string $username;
    private string $password;
    private bool $isAdmin;

    public function __construct(
        string $email,
        string $username,
        string $password,
        bool $isAdmin
        ){

        $this->email = $email;
        $this->username = $username;
        $this->password = $password;
        $this->isAdmin = $isAdmin;
    }

    public function getEmail(): string{
        return $this->email;
    }

    public function getUsername(): string{
        return $this->username;
    }

    public function getPassword(): string{
        return $this->password;
    }

    public function isAdmin(): bool{
        return $this->isAdmin;
    }
}