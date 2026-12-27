<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int) ($_GET["id"] ?? 0);
$livre = ["titre" => "", "auteur" => "", "editeur" => "", "annee" => "", "isbn" => "",
    "resume" => "", "couverture" => null, "categorie_id" => 0,
    "nb_exemplaires" => 1, "nb_disponibles" => 1];

if ($id) {
    $req = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $req->execute([$id]);
    $livre = $req->fetch();
    if (!$livre) die("Livre introuvable.");
}

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pretes = $id ? $livre["nb_exemplaires"] - $livre["nb_disponibles"] : 0;
    foreach (["titre", "auteur", "editeur", "annee", "isbn", "resume"] as $champ) {
        $livre[$champ] = trim($_POST[$champ] ?? "");
    }
    $livre["categorie_id"] = (int) ($_POST["categorie_id"] ?? 0);
    $livre["nb_exemplaires"] = (int) ($_POST["nb_exemplaires"] ?? 0);
    $image = $_FILES["couverture"] ?? null;

    if (!$livre["titre"] || !$livre["auteur"] || !$livre["categorie_id"]) {
        $erreur = "Titre, auteur et catégorie obligatoires.";
    } elseif ($livre["nb_exemplaires"] < $pretes) {
        $erreur = "Nombre d'exemplaires trop petit.";
    } elseif ($image && $image["error"] !== UPLOAD_ERR_NO_FILE) {
        $types = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png"];
        $ok = $image["error"] === UPLOAD_ERR_OK && $image["size"] <= 2 * 1024 * 1024;
        $info = $ok ? getimagesize($image["tmp_name"]) : false;
        if (!$info || !isset($types[$info[2]])) {
            $erreur = "Image JPG ou PNG, 2 Mo maximum.";
        } else {
            if (!is_dir("../assets/uploads")) mkdir("../assets/uploads", 0777, true);
            $nom = bin2hex(random_bytes(8)) . "." . $types[$info[2]];
            if (move_uploaded_file($image["tmp_name"], "../assets/uploads/" . $nom)) {
                $livre["couverture"] = $nom;
            } else {
                $erreur = "L'image n'a pas pu être enregistrée.";
            }
        }
    }

    if (!$erreur) {
        $valeurs = [$livre["titre"], $livre["auteur"], $livre["editeur"],
            $livre["annee"] === "" ? null : (int) $livre["annee"], $livre["isbn"],
            $livre["resume"], $livre["couverture"], $livre["categorie_id"],
            $livre["nb_exemplaires"], $livre["nb_exemplaires"] - $pretes];

        if ($id) {
            $sql = "UPDATE livres SET titre=?, auteur=?, editeur=?, annee=?, isbn=?, resume=?,
                couverture=?, categorie_id=?, nb_exemplaires=?, nb_disponibles=? WHERE id=?";
            $valeurs[] = $id;
        } else {
            $sql = "INSERT INTO livres (titre, auteur, editeur, annee, isbn, resume, couverture,
                categorie_id, nb_exemplaires, nb_disponibles) VALUES (?,?,?,?,?,?,?,?,?,?)";
        }
        $pdo->prepare($sql)->execute($valeurs);
        header("Location: ../livre.php?id=" . ($id ?: $pdo->lastInsertId()));
        exit;
    }
}

$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll();
require "../includes/header.php";
?>
<h1><?= $id ? "Modifier" : "Ajouter" ?> un livre</h1>
<p><?= $erreur ?></p>
<form method="post" enctype="multipart/form-data">
  <?php foreach (["titre" => "Titre", "auteur" => "Auteur", "editeur" => "Éditeur", "annee" => "Année", "isbn" => "ISBN"] as $champ => $texte): ?>
    <p><input name="<?= $champ ?>" placeholder="<?= $texte ?>" value="<?= htmlspecialchars($livre[$champ] ?? "") ?>"></p>
  <?php endforeach; ?>
  <p><textarea name="resume" placeholder="Résumé"><?= htmlspecialchars($livre["resume"] ?? "") ?></textarea></p>
  <p><select name="categorie_id">
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c["id"] ?>" <?= $c["id"] == $livre["categorie_id"] ? "selected" : "" ?>><?= htmlspecialchars($c["nom"]) ?></option>
    <?php endforeach; ?>
  </select></p>
  <p>Exemplaires : <input type="number" name="nb_exemplaires" min="0" value="<?= (int) $livre["nb_exemplaires"] ?>"></p>
  <p>Couverture : <input type="file" name="couverture" accept=".jpg,.jpeg,.png"></p>
  <button>Enregistrer</button>
</form>
<?php require "../includes/footer.php"; ?>