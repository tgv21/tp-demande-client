<?php

$title = 'GEM-Tournoi';
$css = '<link rel="stylesheet" href="assets/css/tournoi.css">';
$lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
$js = '<script src="assets/js/tournoi.js" type="module"></script>';

require_once __DIR__ . '/assets/php/template/head.php';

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

?>

<header>
    <h1><?= htmlspecialchars($tournament->getName()); ?></h1>
</header>

<main>

    <?php require __DIR__ . '/assets/php/template/card.php'?>
        
    <section>
        <h3>Equipes inscrites:</h3>
        <?php foreach($inscriptionRepo->getInscriptionsFromTournament($tournament->getId()) as $inscription):?>
            <p><?= htmlspecialchars($userRepo->getUserFromEmail($inscription->getUserEmail())->getUsername()); ?></p>
        <?php endforeach; ?>

        <?php if(isset($_SESSION['email']) && $_SESSION['email'] != null): ?>
            <?php if(!$inscriptionRepo->isRegistered($_SESSION['email'], $tournament->getId())):?>
                <?php if(count($inscriptionRepo->getInscriptionsFromTournament($tournament->getId())) < $tournament->getMaxPlayers()): ?>
                    <a href= <?= "/assets/php/api/register.php?id=" . $tournament->getId() ?>>S'inscrire</a>
                <?php endif ?>
            <?php else: ?>
                <a href= <?= "/assets/php/api/unregister.php?id=" . $tournament->getId() ?>>Se désinscrire</a>
            <?php endif ?>
        <?php endif ?>
    </section>

</main>

<?php require_once __DIR__ . '/assets/php/template/footer.php';?>