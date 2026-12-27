<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "etudiant") {
    header("Location: ../auth/login.php");
    exit;
}
$user = $_SESSION["id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $req = $pdo->prepare("UPDATE reservations SET statut = 'annulee'
        WHERE id = ? AND utilisateur_id = ? AND statut = 'en_attente'");
    $req->execute([(int) ($_POST["id"] ?? 0), $user]);
    header("Location: dashboard.php");
    exit;
}

$req = $pdo->prepare("SELECT r.id, l.titre FROM reservations r
    JOIN livres l ON l.id = r.livre_id
    WHERE r.utilisateur_id = ? AND r.statut = 'en_attente'");
$req->execute([$user]);
$reservations = $req->fetchAll();

$req = $pdo->prepare("SELECT l.titre, e.date_retour_prevue, e.date_retour_effective,
    (e.date_retour_effective IS NULL AND e.date_retour_prevue < CURDATE()) AS retard
    FROM emprunts e JOIN livres l ON l.id = e.livre_id
    WHERE e.utilisateur_id = ? ORDER BY e.date_emprunt DESC");
$req->execute([$user]);

$encours = [];
$historique = [];
$retards = 0;
foreach ($req->fetchAll() as $e) {
    if ($e["date_retour_effective"]) $historique[] = $e;
    else $encours[] = $e;
    $retards += $e["retard"];
}
require "../includes/header.php";
?>
<h1>Espace étudiant</h1>
<p><a href="profil.php">Mon profil</a></p>
<p>Emprunts en cours : <?= count($encours) ?> |
   Réservations en attente : <?= count($reservations) ?> |
   Retards : <?= $retards ?></p>

<h2>Mes réservations</h2>
<?php foreach ($reservations as $r): ?>
  <form method="post">
    <?= htmlspecialchars($r["titre"]) ?>
    <input type="hidden" name="id" value="<?= $r["id"] ?>">
    <button>Annuler</button>
  </form>
<?php endforeach; ?>

<h2>Mes emprunts</h2>
<?php foreach ($encours as $e): ?>
  <p style="<?= $e["retard"] ? "color:red" : "" ?>">
    <?= htmlspecialchars($e["titre"]) ?> : retour prévu le <?= $e["date_retour_prevue"] ?>
  </p>
<?php endforeach; ?>

<h2>Historique</h2>
<?php foreach ($historique as $e): ?>
  <p><?= htmlspecialchars($e["titre"]) ?> : rendu le <?= $e["date_retour_effective"] ?></p>
<?php endforeach; ?>
<?php require "../includes/footer.php"; ?>