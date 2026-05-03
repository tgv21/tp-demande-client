<?php

require_once __DIR__ . '/../database/Database.php';
$db = Database::getInstance();

require_once __DIR__ . '/../database/repository/TournamentRepository.php';
$tournamentRepo = new TournamentRepository($db->getPDO());

require_once __DIR__ . '/../database/repository/UserRepository.php';
$userRepo = new UserRepository($db->getPDO());

require_once __DIR__ . '/../database/repository/InscriptionRepository.php';
$inscriptionRepo = new InscriptionRepository($db->getPDO());

require_once __DIR__ . '/../database/service/SignService.php';
$signService = new SignService($userRepo);

require_once __DIR__ . '/../database/service/RegisterService.php';
$registerService = new RegisterService($inscriptionRepo, $tournamentRepo);