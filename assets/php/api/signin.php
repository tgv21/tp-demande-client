<?php

require_once __DIR__ . "/../template/database.php";

session_start();

if(!isset($_POST['email'])){
    echo json_encode([
        "success" => false,
        "message" => "Champ email vide" 
    ]);
    exit;
}

if(!isset($_POST['password'])){
    echo json_encode([
        "success" => false,
        "message" => "Champ username vide" 
    ]);
    exit;
}

$email = $_POST['email'];
$password = $_POST['password'];

try{
    $user = $signService->signin($email, $password);
    $_SESSION['email'] = $user->getEmail();
    $_SESSION['username'] = $user->getUsername();
    echo json_encode([
        "success" => true,
        "message" => ''
    ]);
}catch (PDOException $e){
    echo json_encode([
        "success" => false,
        "message" => "Erreur interne"
    ]);
}catch (Exception $e){
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

exit;