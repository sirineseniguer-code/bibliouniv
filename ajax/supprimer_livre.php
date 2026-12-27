<?php
require "../includes/db.php";
header("Content-Type: application/json");

if (($_SESSION["role"] ?? "") !== "admin" || $_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["ok" => false, "message" => "Accès refusé."]);
    exit;
}

try {
    $req = $pdo->prepare("DELETE FROM livres WHERE id = ?");
    $req->execute([(int) ($_POST["id"] ?? 0)]);
    echo json_encode(["ok" => true]);
} catch (PDOException $e) {
    echo json_encode(["ok" => false, "message" => "Ce livre a des emprunts ou des réservations."]);
}