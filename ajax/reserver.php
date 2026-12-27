<?php
require "../includes/db.php";
header("Content-Type: application/json");

function repondre($ok, $message) {
    echo json_encode(["ok" => $ok, "message" => $message]);
    exit;
}

if (($_SESSION["role"] ?? "") !== "etudiant" || $_SERVER["REQUEST_METHOD"] !== "POST") {
    repondre(false, "Connectez-vous comme étudiant.");
}
$user = $_SESSION["id"];
$livre = (int) ($_POST["livre_id"] ?? 0);

$pdo->beginTransaction();
$req = $pdo->prepare("SELECT actif FROM utilisateurs WHERE id = ? FOR UPDATE");
$req->execute([$user]);
if (!$req->fetchColumn()) repondre(false, "Compte désactivé.");

function compter($pdo, $sql, $valeurs) {
    $req = $pdo->prepare($sql);
    $req->execute($valeurs);
    return (int) $req->fetchColumn();
}

if (!compter($pdo, "SELECT COUNT(*) FROM livres WHERE id = ? AND nb_disponibles > 0", [$livre]))
    repondre(false, "Livre indisponible.");

if (compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL AND date_retour_prevue < CURDATE()", [$user]))
    repondre(false, "Vous avez un retard non réglé.");

$deja = compter($pdo, "SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND livre_id = ? AND statut = 'en_attente'", [$user, $livre])
      + compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND livre_id = ? AND date_retour_effective IS NULL", [$user, $livre]);
if ($deja) repondre(false, "Vous avez déjà ce livre.");

$actifs = compter($pdo, "SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente'", [$user])
        + compter($pdo, "SELECT COUNT(*) FROM emprunts WHERE utilisateur_id = ? AND date_retour_effective IS NULL", [$user]);
if ($actifs >= 3) repondre(false, "Maximum 3 emprunts ou réservations.");

$req = $pdo->prepare("INSERT INTO reservations (utilisateur_id, livre_id) VALUES (?, ?)");
$req->execute([$user, $livre]);
$pdo->commit();
repondre(true, "Réservation enregistrée !");