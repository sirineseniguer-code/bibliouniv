<?php
require "includes/db.php";

$total = $pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn();
echo "Bonjour BiblioUniv : " . $total . " livres";
?>