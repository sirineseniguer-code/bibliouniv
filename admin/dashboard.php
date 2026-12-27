<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

function compter($pdo, $sql) {
    return $pdo->query($sql)->fetchColumn();
}
$stats = [
    "Livres" => compter($pdo, "SELECT COUNT(*) FROM livres"),
    "Étudiants" => compter($pdo, "SELECT COUNT(*) FROM utilisateurs WHERE role = 'etudiant'"),
    "Emprunts en cours" => compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE date_retour_effective IS NULL"),
    "Retards" => compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE date_retour_effective IS NULL AND date_retour_prevue < CURDATE()"),
    "Réservations en attente" => compter($pdo, "SELECT COUNT(*) FROM reservations WHERE statut = 'en_attente'")
];

$lignes = $pdo->query("SELECT c.nom, COUNT(e.id) AS total
    FROM categories c
    LEFT JOIN livres l ON l.categorie_id = c.id
    LEFT JOIN emprunts e ON e.livre_id = l.id
    GROUP BY c.id, c.nom")->fetchAll();

require "../includes/header.php";
?>
<h1>Espace administrateur</h1>

<p>
  <a href="categories.php">Catégories</a> |
  <a href="livres.php">Livres</a> |
  <a href="livre_form.php">Ajouter un livre</a> |
  <a href="reservations.php">Réservations</a> |
  <a href="emprunts.php">Emprunts</a> |
  <a href="etudiants.php">Étudiants</a> |
  <a href="messages.php">Messages</a>
</p>

<section class="cartes">
  <?php foreach ($stats as $titre => $total): ?>
    <article><h3><?= $titre ?></h3><p><?= $total ?></p></article>
  <?php endforeach; ?>
</section>

<h2>Emprunts par catégorie</h2>
<canvas id="graphique"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.querySelector("#graphique"), {
  type: "bar",
  data: {
    labels: <?= json_encode(array_column($lignes, "nom"), JSON_HEX_TAG) ?>,
    datasets: [{
      label: "Emprunts",
      data: <?= json_encode(array_column($lignes, "total")) ?>,
      backgroundColor: "#1f3a5f"
    }]
  },
  options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
</script>
<?php require "../includes/footer.php"; ?>