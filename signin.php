<?php

$title = 'GEM-Connection';
$css = '<link rel="stylesheet" href="assets/css/signin.css">';
$js = '<script src="assets/js/signin.js" type="module"></script>';
$lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);

require_once __DIR__ . '/assets/php/template/head.php';

?>

<header>
    <h1>Connection</h1>
</header>

<main>

    <form>
        <p id="result"></p>

        <label for="email">Email</label>
        <input type="email" id="email" placeholder="Email" autocomplete="email" name="email" required>
        <p class= "input_error" id="email_error"></p>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" placeholder="Mot de passe" autocomplete="new-password" name="password" required>
        <p class="input_error" id="password_error"></p>

        <button type="submit">Envoyer</button>
    </form>

</main>

<?php require_once 'assets/php/template/footer.php'; ?>