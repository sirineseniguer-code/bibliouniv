<?php
require "includes/db.php";

$id = (int) ($_GET["id"] ?? 0);
$req = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
$req->execute([$id]);
$livre = $req->fetch();

require "includes/header.php";
?>
<?php if (!$livre): ?>
  <p>Livre introuvable.</p>
<?php else: ?>
  <h1><?= htmlspecialchars($livre["titre"]) ?></h1>
  <p>Auteur : <?= htmlspecialchars($livre["auteur"]) ?></p>
  <p>Éditeur : <?= htmlspecialchars($livre["editeur"] ?? "Non renseigné") ?></p>
  <p>Année : <?= htmlspecialchars($livre["annee"] ?? "Non renseignée") ?></p>
  <p>ISBN : <?= htmlspecialchars($livre["isbn"] ?? "") ?></p>
  <p>Résumé : <?= htmlspecialchars($livre["resume"] ?? "Pas encore de résumé") ?></p>
  <p>Exemplaires disponibles : <?= (int) $livre["nb_disponibles"] ?></p>
  <?php if (($_SESSION["role"] ?? "") === "etudiant" && $livre["nb_disponibles"] > 0): ?>
  <button id="reserver" data-id="<?= $livre["id"] ?>">Réserver</button>
  <p id="retour"></p>
  <script>
  document.querySelector("#reserver").addEventListener("click", async (e) => {
    const reponse = await fetch("ajax/reserver.php", {
      method: "POST",
      body: new URLSearchParams({ livre_id: e.target.dataset.id })
    });
    const donnees = await reponse.json();
    document.querySelector("#retour").textContent = donnees.message;
  });
  </script>
<?php endif; ?>
<?php endif; ?>
<?php require "includes/footer.php"; ?>