<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "etudiant") {
    header("Location: ../auth/login.php");
    exit;
}
require "../includes/header.php";
?>
<h1>Espace étudiant</h1>
<?php require "../includes/footer.php"; ?>