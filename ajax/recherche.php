<?php
require "../includes/db.php";
header("Content-Type: application/json");

$mot = "%" . trim($_GET["q"] ?? "") . "%";
$categorie = (int) ($_GET["categorie"] ?? 0);
$dispo = $_GET["dispo"] ?? "";
$page = max(1, (int) ($_GET["page"] ?? 1));

$where = "WHERE (l.titre LIKE ? OR l.auteur LIKE ? OR l.isbn LIKE ?)";
$valeurs = [$mot, $mot, $mot];

if ($categorie > 0) {
    $where .= " AND l.categorie_id = ?";
    $valeurs[] = $categorie;
}
if ($dispo === "1") $where .= " AND l.nb_disponibles > 0";
if ($dispo === "0") $where .= " AND l.nb_disponibles = 0";

$req = $pdo->prepare("SELECT COUNT(*) FROM livres l $where");
$req->execute($valeurs);
$pages = ceil($req->fetchColumn() / 9);

$debut = ($page - 1) * 9;
$req = $pdo->prepare("SELECT l.id, l.titre, l.auteur, l.couverture, l.nb_disponibles, c.nom AS categorie
    FROM livres l JOIN categories c ON c.id = l.categorie_id
    $where ORDER BY l.titre LIMIT 9 OFFSET $debut");
$req->execute($valeurs);

echo json_encode(["livres" => $req->fetchAll(PDO::FETCH_ASSOC), "pages" => $pages]);