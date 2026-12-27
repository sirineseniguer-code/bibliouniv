<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}
$livres = $pdo->query("SELECT id, titre, auteur FROM livres ORDER BY titre")->fetchAll();
require "../includes/header.php";
?>
<h1>Livres</h1>
<p><a href="livre_form.php">Ajouter un livre</a></p>

<?php foreach ($livres as $l): ?>
  <p>
    <?= htmlspecialchars($l["titre"]) ?> (<?= htmlspecialchars($l["auteur"]) ?>)
    <a href="livre_form.php?id=<?= $l["id"] ?>">Modifier</a>
    <button class="supprimer" data-id="<?= $l["id"] ?>">Supprimer</button>
  </p>
<?php endforeach; ?>

<script>
for (const bouton of document.querySelectorAll(".supprimer")) {
  bouton.addEventListener("click", async () => {
    if (!confirm("Supprimer ce livre ?")) return;
    const reponse = await fetch("../ajax/supprimer_livre.php", {
      method: "POST",
      body: new URLSearchParams({ id: bouton.dataset.id })
    });
    const donnees = await reponse.json();
    if (donnees.ok) bouton.parentElement.remove();
    else alert(donnees.message);
  });
}
</script>
<?php require "../includes/footer.php"; ?>