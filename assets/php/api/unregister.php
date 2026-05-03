<?php

session_start();

require_once __DIR__ . '/../template/database.php';

if(!isset($_GET['id'])){
    http_response_code(404);
    exit;
}

$tournament = $tournamentRepo->getTournamentFromId($_GET['id']);

if($tournament == null){
    http_response_code(404);
    echo "Ce tournoi n'existe pas !";
    exit;
}

if(!isset($_SESSION['email']) || $_SESSION['email'] == null){
    echo "Utilisateur non connecté";
    exit;
}

try{
    $inscriptionRepo->unregister($_SESSION['email'], $tournament->getId());
    header('Location: /../../../tournoi.php?id=' . $tournament->getId());
}catch(PDOException $e){
    echo "Erreur interne";
    exit;
}catch(Exception $e){
    echo $e->getMessage();
}

exit;