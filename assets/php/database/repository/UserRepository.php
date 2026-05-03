<?php

require_once __DIR__ . '/Repository.php';
require_once __DIR__ . '/../entity/User.php';

class UserRepository extends Repository{

    public function getAllUsers(): array{

        $stmt = $this->pdo->query("SELECT * FROM users");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $users = [];
        foreach ($rows as $row) {
            $users[] = new User(
                $row['email'],
                $row['username'],
                $row['password'],
                (bool) $row['is_admin']
            );
        }

        return $users;
    }

    public function insertUser(User $user): void{

        $stmt = $this->pdo->prepare("
            INSERT INTO users (email, username, password, is_admin)
            VALUES (:email, :username, :password, :is_admin)
        ");

        $stmt->bindValue(':email', $user->getEmail());
        $stmt->bindValue(':username', $user->getUsername());
        $stmt->bindValue(':password', $user->getPassword());
        $stmt->bindValue(':is_admin', $user->isAdmin() ? 1 : 0);

        $stmt->execute();
    }

    public function doEmailExists(string $email): bool{
        $stmt = $this->pdo->prepare("SELECT email FROM users WHERE email = :email");
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return (bool) $stmt->fetch();
    }

    public function getUserFromEmail(string $email): User{
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$user){
            throw new PDOException("Le mail n'existe pas");
        }

        return new User($user['email'], $user['username'], $user['password'], (bool) $user['is_admin']);
    }

    public static function hash(string $passphrase): string{
        return password_hash($passphrase, PASSWORD_DEFAULT);
    }
}