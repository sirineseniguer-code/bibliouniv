<?php
require "../includes/db.php";
header("Content-Type: application/json");

$mot = "%" . trim($_GET["q"] ?? "") . "%";

$sql = "SELECT l.id, l.titre, l.auteur, l.couverture, l.nb_disponibles, c.nom AS categorie
        FROM livres l
        JOIN categories c ON c.id = l.categorie_id
        WHERE l.titre LIKE ? OR l.auteur LIKE ? OR l.isbn LIKE ?
        ORDER BY l.titre";
$req = $pdo->prepare($sql);
$req->execute([$mot, $mot, $mot]);

echo json_encode($req->fetchAll(PDO::FETCH_ASSOC));