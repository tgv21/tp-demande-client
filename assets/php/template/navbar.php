<script src="assets/js/navbar.js" type="module"></script>

<nav>

    <a href="/">Acceuil</a></li>

    <button id= "themeButton"></button>

    <?php if(!isset($_SESSION['email'])): ?>
        <a href="/signin.php">Se connecter</a></li>
        <a href="/signup.php">S'inscrire</a></li>
    <?php else: ?>
        <p><?= htmlspecialchars($_SESSION['username']); ?></p>
        <a href="/assets/php/api/logout.php">Se déconnecter</a></li>
    <?php endif;?>

</nav>