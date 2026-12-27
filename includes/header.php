<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BiblioUniv</title>
  <link rel="stylesheet" href="/bibliouniv/assets/css/style.css">
</head>
<body>
<header>
  <nav>
    <a href="/bibliouniv/index.php">Accueil</a>
    <a href="/bibliouniv/catalogue.php">Catalogue</a>
    <a href="/bibliouniv/contact.php">Contact</a>
    <?php if (isset($_SESSION["id"])): ?>
      <a href="/bibliouniv/<?= $_SESSION["role"] ?>/dashboard.php">Mon espace</a>
    <a href="/bibliouniv/auth/logout.php">Déconnexion</a>
    <?php else: ?>
  <a href="/bibliouniv/auth/login.php">Connexion</a>
  <a href="/bibliouniv/auth/register.php">Inscription</a>
     <?php endif; ?>
  </nav>
</header>
<main></main>