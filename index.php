<?php
require "includes/db.php";
$livres = $pdo->query("SELECT titre, auteur FROM livres ORDER BY date_ajout DESC, id DESC LIMIT 6")->fetchAll();
require "includes/header.php";
?>
<h1>Bienvenue à BiblioUniv</h1>
<p>La bibliothèque de la faculté, en ligne.</p>
<p>Horaires : dimanche à jeudi, 8h à 16h.</p>

<h2>Derniers livres ajoutés</h2>
<section class="cartes">
<?php foreach ($livres as $livre): ?>
  <article>
    <h3><?= htmlspecialchars($livre["titre"]) ?></h3>
    <p><?= htmlspecialchars($livre["auteur"]) ?></p>
  </article>
<?php endforeach; ?>
</section>
<?php require "includes/footer.php"; ?>