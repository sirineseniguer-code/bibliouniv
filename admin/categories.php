<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);
    $nom = trim($_POST["nom"] ?? "");

    if ($action === "ajouter" && $nom !== "") {
        $req = $pdo->prepare("INSERT INTO categories (nom) VALUES (?)");
        $req->execute([$nom]);
    }
    if ($action === "modifier" && $nom !== "") {
        $req = $pdo->prepare("UPDATE categories SET nom = ? WHERE id = ?");
        $req->execute([$nom, $id]);
    }
    if ($action === "supprimer") {
        try {
            $req = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $req->execute([$id]);
        } catch (PDOException $e) {
            $message = "Impossible : cette catégorie contient des livres.";
        }
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
require "../includes/header.php";
?>
<h1>Catégories</h1>
<p><?= $message ?></p>

<form method="post">
  <input name="nom" placeholder="Nouvelle catégorie" required>
  <button name="action" value="ajouter">Ajouter</button>
</form>

<?php foreach ($categories as $c): ?>
  <form method="post">
    <input type="hidden" name="id" value="<?= $c["id"] ?>">
    <input name="nom" value="<?= htmlspecialchars($c["nom"]) ?>" required>
    <button name="action" value="modifier">Modifier</button>
    <button name="action" value="supprimer" onclick="return confirm('Supprimer ?')">Supprimer</button>
  </form>
<?php endforeach; ?>
<?php require "../includes/footer.php"; ?>