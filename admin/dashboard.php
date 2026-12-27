<?php
require "../includes/db.php";

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

require "../includes/header.php";
?>
<h1>Espace administrateur</h1>
<?php require "../includes/footer.php"; ?>