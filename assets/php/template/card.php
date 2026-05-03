<article>

    <header>
        <h2><?= htmlspecialchars($tournament->getName()); ?></h2>
    </header>

    <section>
        <p><?= htmlspecialchars($tournament->getDescription()); ?></p>
        <p>Date: <?= htmlspecialchars($tournament->getDate()); ?></p>
        <p>Inscris: <?= count($inscriptionRepo->getInscriptionsFromTournament($tournament->getId())) . '/' . $tournament->getMaxPlayers(); ?></p>
        <a href="tournoi.php?id=<?= $tournament->getId(); ?>">
            <img src="assets/img/<?= htmlspecialchars($tournament->getImage()); ?>" alt= <?= "Tournoi" . $tournament->getId(); ?>>
        </a>
    </section>

</article>