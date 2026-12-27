<?php
require "../includes/db.php";
header("Content-Type: application/json");

$champ = $_POST["champ"] ?? "";
$valeur = trim($_POST["valeur"] ?? "");
$pris = false;

if ($champ === "email" || $champ === "matricule") {
    $req = $pdo->prepare("SELECT id FROM utilisateurs WHERE $champ = ?");
    $req->execute([$valeur]);
    $pris = (bool) $req->fetch();
}
echo json_encode(["pris" => $pris]);