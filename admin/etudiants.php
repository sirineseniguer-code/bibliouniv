<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $req = $pdo->prepare("UPDATE utilisateurs SET actif = 1 - actif WHERE id = ? AND role = 'etudiant'");
    $req->execute([(int) ($_POST["id"] ?? 0)]);
}

$q = trim($_GET["q"] ?? "");
$mot = "%" . $q . "%";
$req = $pdo->prepare("SELECT id, nom, prenom, matricule, email, actif FROM utilisateurs
    WHERE role = 'etudiant' AND (nom LIKE ? OR prenom LIKE ? OR matricule LIKE ? OR email LIKE ?)
    ORDER BY nom");
$req->execute([$mot, $mot, $mot, $mot]);
$etudiants = $req->fetchAll();
require "../includes/header.php";
?>
<h1>Étudiants</h1>
<form method="get">
  <input name="q" placeholder="Nom, matricule ou e-mail" value="<?= htmlspecialchars($q) ?>">
  <button>Rechercher</button>
</form>

<?php if (!$etudiants): ?><p>Aucun étudiant.</p><?php endif; ?>

<?php foreach ($etudiants as $e): ?>
  <form method="post">
    <?= htmlspecialchars($e["nom"] . " " . $e["prenom"] . " | " . $e["matricule"] . " | " . $e["email"]) ?>
    (<?= $e["actif"] ? "Actif" : "Désactivé" ?>)
    <input type="hidden" name="id" value="<?= $e["id"] ?>">
    <button><?= $e["actif"] ? "Désactiver" : "Activer" ?></button>
  </form>
<?php endforeach; ?>
<?php require "../includes/footer.php"; ?>