<?php
require "../includes/db.php";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $req = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([trim($_POST["email"] ?? "")]);
    $user = $req->fetch();

    if ($user && $user["actif"] && password_verify($_POST["mdp"] ?? "", $user["mot_de_passe"])) {
        session_regenerate_id(true);
        $_SESSION["id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        header("Location: ../" . $user["role"] . "/dashboard.php");
        exit;
    }
    $erreur = "Connexion impossible : vérifiez vos informations.";
}
require "../includes/header.php";
?>
<h1>Connexion</h1>
<p><?= $erreur ?></p>
<form method="post">
  <p><input type="email" name="email" placeholder="E-mail" required></p>
  <p><input type="password" name="mdp" placeholder="Mot de passe" required></p>
  <button>Se connecter</button>
</form>
<?php require "../includes/footer.php"; ?>