<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "etudiant") {
    header("Location: ../auth/login.php");
    exit;
}
$user = $_SESSION["id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (($_POST["action"] ?? "") === "infos") {
        $nom = trim($_POST["nom"] ?? "");
        $prenom = trim($_POST["prenom"] ?? "");
        $groupe = trim($_POST["groupe"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if (!$nom || !$prenom || !$groupe || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Vérifiez tous les champs.";
        } else {
            try {
                $pdo->prepare("UPDATE utilisateurs SET nom = ?, prenom = ?, groupe = ?, email = ? WHERE id = ?")
                    ->execute([$nom, $prenom, $groupe, $email, $user]);
                $message = "Informations modifiées.";
            } catch (PDOException $e) {
                $message = "Cet e-mail est déjà utilisé.";
            }
        }
    }

    if (($_POST["action"] ?? "") === "mdp") {
        $req = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE id = ?");
        $req->execute([$user]);
        $hash = $req->fetchColumn();
        $nouveau = $_POST["nouveau"] ?? "";

        if (!password_verify($_POST["ancien"] ?? "", $hash)) {
            $message = "Ancien mot de passe incorrect.";
        } elseif (strlen($nouveau) < 8) {
            $message = "8 caractères minimum.";
        } else {
            $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?")
                ->execute([password_hash($nouveau, PASSWORD_DEFAULT), $user]);
            $message = "Mot de passe modifié.";
        }
    }
}

$req = $pdo->prepare("SELECT nom, prenom, groupe, email FROM utilisateurs WHERE id = ?");
$req->execute([$user]);
$u = $req->fetch();
require "../includes/header.php";
?>
<h1>Mon profil</h1>
<p><?= $message ?></p>

<form method="post">
  <p><input name="nom" value="<?= htmlspecialchars($u["nom"]) ?>" required></p>
  <p><input name="prenom" value="<?= htmlspecialchars($u["prenom"]) ?>" required></p>
  <p><input name="groupe" value="<?= htmlspecialchars($u["groupe"] ?? "") ?>" required></p>
  <p><input type="email" name="email" value="<?= htmlspecialchars($u["email"]) ?>" required></p>
  <button name="action" value="infos">Modifier</button>
</form>

<h2>Changer le mot de passe</h2>
<form method="post">
  <p><input type="password" name="ancien" placeholder="Ancien mot de passe" required></p>
  <p><input type="password" name="nouveau" placeholder="Nouveau mot de passe" minlength="8" required></p>
  <button name="action" value="mdp">Changer</button>
</form>
<?php require "../includes/footer.php"; ?>