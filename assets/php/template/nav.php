<!doctype html>
<html lang="<?= $lang ?: 'fr'; ?>">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <title>
      <?= $title ?: 'Titre site'; ?>
  </title>

  <link href="assets/css/style.css" rel="stylesheet"/>
  <link href="assets/css/<?= $title ?: 'index'?>.css" rel="stylesheet"/>

    <?= $js; ?>
</head>

<body>

<nav>
  <a href="/">Acceuil</a>
  <a href="/connection.php">Connexion</a>
</nav>