<?php

$title = 'GEM-Acceuil';
$css = '<link rel="stylesheet" href="assets/css/index.css">';
$lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
$js = '<script src="assets/js/index.js" type="module"></script>';

require_once __DIR__ . '/assets/php/template/head.php';

$tournaments = $tournamentRepo->getAllTournaments();

?>

<header>
    <h1>Tournois</h1>
</header>

<main>

    <?php foreach($tournaments as $tournament):?>
        <?php require __DIR__ . '/assets/php/template/card.php'; ?>
    <?php endforeach; ?>
 
</main>

<?php

require_once 'assets/php/template/footer.php';