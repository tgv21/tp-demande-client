<!doctype html>
<html lang="<?= $lang ?: 'fr'; ?>">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <title>
    <?= $title ?: 'Acceuil'; ?>
  </title>

  <link href="assets/img/icone.png" rel="icon">
  <link href="assets/css/style.css" rel="stylesheet"/>

  <?= $css; ?>

  <?= $js; ?>
</head>

<body class="<?= htmlspecialchars($_SESSION['theme']); ?>">