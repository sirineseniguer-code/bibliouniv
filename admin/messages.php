<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $req = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?");
    $req->execute([(int) ($_POST["id"] ?? 0)]);
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC, id DESC")->fetchAll();
require "../includes/header.php";
?>
<h1>Messages reçus</h1>
<?php if (!$messages): ?><p>Aucun message.</p><?php endif; ?>

<?php foreach ($messages as $m): ?>
  <article>
    <h3><?= htmlspecialchars($m["sujet"]) ?> <?= $m["lu"] ? "" : "(Nouveau)" ?></h3>
    <p><?= htmlspecialchars($m["nom"] . " | " . $m["email"] . " | " . $m["date_envoi"]) ?></p>
    <p><?= nl2br(htmlspecialchars($m["message"])) ?></p>
    <?php if (!$m["lu"]): ?>
      <form method="post">
        <input type="hidden" name="id" value="<?= $m["id"] ?>">
        <button>Marquer comme lu</button>
      </form>
    <?php endif; ?>
    <hr>
  </article>
<?php endforeach; ?>
<?php require "../includes/footer.php"; ?>