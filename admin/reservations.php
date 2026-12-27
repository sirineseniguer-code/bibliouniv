<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pdo->beginTransaction();
    $req = $pdo->prepare("SELECT * FROM reservations WHERE id = ? AND statut = 'en_attente' FOR UPDATE");
    $req->execute([(int) ($_POST["id"] ?? 0)]);
    $r = $req->fetch();

    if ($r && ($_POST["action"] ?? "") === "refuser") {
        $pdo->prepare("UPDATE reservations SET statut = 'refusee' WHERE id = ?")->execute([$r["id"]]);
    }
    if ($r && ($_POST["action"] ?? "") === "valider") {
        $req = $pdo->prepare("UPDATE livres SET nb_disponibles = nb_disponibles - 1 WHERE id = ? AND nb_disponibles > 0");
        $req->execute([$r["livre_id"]]);

        if ($req->rowCount()) {
            $pdo->prepare("UPDATE reservations SET statut = 'validee' WHERE id = ?")->execute([$r["id"]]);
            $pdo->prepare("INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue)
                VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY))")
                ->execute([$r["utilisateur_id"], $r["livre_id"]]);
        } else {
            $message = "Aucun exemplaire disponible.";
        }
    }
    $pdo->commit();
}

$reservations = $pdo->query("SELECT r.id, u.nom, u.prenom, l.titre
    FROM reservations r
    JOIN utilisateurs u ON u.id = r.utilisateur_id
    JOIN livres l ON l.id = r.livre_id
    WHERE r.statut = 'en_attente'
    ORDER BY r.date_reservation")->fetchAll();
require "../includes/header.php";
?>
<h1>Réservations en attente</h1>
<p><?= $message ?></p>
<?php if (!$reservations): ?><p>Aucune réservation.</p><?php endif; ?>

<?php foreach ($reservations as $r): ?>
  <form method="post">
    <?= htmlspecialchars($r["prenom"] . " " . $r["nom"] . " : " . $r["titre"]) ?>
    <input type="hidden" name="id" value="<?= $r["id"] ?>">
    <button name="action" value="valider">Valider</button>
    <button name="action" value="refuser">Refuser</button>
  </form>
<?php endforeach; ?>
<?php require "../includes/footer.php"; ?>