<?php
require "../includes/db.php";
header("Content-Type: application/json");

$nom = trim($_POST["nom"] ?? "");
$email = trim($_POST["email"] ?? "");
$sujet = trim($_POST["sujet"] ?? "");
$message = trim($_POST["message"] ?? "");

if (!$nom || !$sujet || !$message || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["ok" => false, "message" => "Vérifiez tous les champs."]);
    exit;
}

$req = $pdo->prepare("INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)");
$req->execute([$nom, $email, $sujet, $message]);
echo json_encode(["ok" => true, "message" => "Message envoyé !"]);