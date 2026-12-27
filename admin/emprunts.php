<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pdo->beginTransaction();
    $req = $pdo->prepare("SELECT livre_id FROM emprunts WHERE id = ? AND date_retour_effective IS NULL FOR UPDATE");
    $req->execute([(int) ($_POST["id"] ?? 0)]);
    $livre = $req->fetchColumn();

    if ($livre) {
        $pdo->prepare("UPDATE emprunts SET date_retour_effective = CURDATE(), statut = 'rendu' WHERE id = ?")
            ->execute([(int) $_POST["id"]]);
        $pdo->prepare("UPDATE livres SET nb_disponibles = nb_disponibles + 1 WHERE id = ?")
            ->execute([$livre]);
    }
    $pdo->commit();
    header("Location: emprunts.php");
    exit;
}

$pdo->query("UPDATE emprunts SET statut = 'en_retard'
    WHERE date_retour_effective IS NULL AND date_retour_prevue < CURDATE()");

$emprunts = $pdo->query("SELECT e.id, e.date_retour_prevue, e.statut, u.nom, u.prenom, l.titre
    FROM emprunts e
    JOIN utilisateurs u ON u.id = e.utilisateur_id
    JOIN livres l ON l.id = e.livre_id
    WHERE e.date_retour_effective IS NULL
    ORDER BY e.date_retour_prevue")->fetchAll();
require "../includes/header.php";
?>
<h1>Emprunts en cours</h1>
<?php if (!$emprunts): ?><p>Aucun emprunt.</p><?php endif; ?>

<?php foreach ($emprunts as $e): ?>
  <form method="post" style="<?= $e["statut"] === "en_retard" ? "color:red" : "" ?>">
    <?= htmlspecialchars($e["prenom"] . " " . $e["nom"] . " : " . $e["titre"]) ?>
    (retour prévu : <?= $e["date_retour_prevue"] ?>)
    <?= $e["statut"] === "en_retard" ? "EN RETARD" : "" ?>
    <input type="hidden" name="id" value="<?= $e["id"] ?>">
    <button>Enregistrer le retour</button>
  </form>
<?php endforeach; ?>
<?php require "../includes/footer.php"; ?>