<?php
require "../includes/db.php";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $matricule = trim($_POST["matricule"] ?? "");
    $groupe = trim($_POST["groupe"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["mdp"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";

    if (!$nom || !$prenom || !$matricule || !$groupe) {
        $erreur = "Remplissez tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "E-mail invalide.";
    } elseif (strlen($mdp) < 8) {
        $erreur = "Mot de passe : 8 caractères minimum.";
    } elseif ($mdp !== $confirmation) {
        $erreur = "Les mots de passe sont différents.";
    } else {
        try {
            $req = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, matricule, groupe, email, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?)");
            $req->execute([$nom, $prenom, $matricule, $groupe, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
            header("Location: register.php?ok=1");
            exit;
        } catch (PDOException $e) {
            $erreur = "E-mail ou matricule déjà utilisé.";
        }
    }
}
require "../includes/header.php";
?>
<h1>Inscription</h1>
<?php if (isset($_GET["ok"])): ?><p>Compte créé !</p><?php endif; ?>
<p id="message"><?= htmlspecialchars($erreur) ?></p>

<form method="post" id="form">
  <p><input name="nom" placeholder="Nom" required></p>
  <p><input name="prenom" placeholder="Prénom" required></p>
  <p><input name="matricule" placeholder="Matricule" required></p>
  <p><input name="groupe" placeholder="Groupe" required></p>
  <p><input type="email" name="email" placeholder="E-mail" required></p>
  <p><input type="password" name="mdp" placeholder="Mot de passe" minlength="8" required></p>
  <p><input type="password" name="confirmation" placeholder="Confirmation" required></p>
  <button>S'inscrire</button>
</form>

<script>
const form = document.querySelector("#form");
const message = document.querySelector("#message");

for (const nom of ["email", "matricule"]) {
  form.elements[nom].addEventListener("change", async () => {
    const reponse = await fetch("../ajax/verifier.php", {
      method: "POST",
      body: new URLSearchParams({ champ: nom, valeur: form.elements[nom].value })
    });
    const donnees = await reponse.json();
    message.textContent = donnees.pris ? "Ce " + nom + " est déjà utilisé." : "";
  });
}

form.addEventListener("submit", (e) => {
  if (form.elements.mdp.value !== form.elements.confirmation.value) {
    e.preventDefault();
    message.textContent = "Les mots de passe sont différents.";
  }
});
</script>
<?php require "../includes/footer.php"; ?>