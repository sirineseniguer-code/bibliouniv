<?php
require "../includes/db.php";
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}
require "../includes/header.php";
?>
<h1>Espace administrateur</h1>
<p><a href="categories.php">Gérer les catégories</a></p>
<p><a href="livres.php">Gérer les livres</a></p>
<p><a href="livre_form.php">Ajouter un livre</a></p>
<p><a href="reservations.php">Réservations</a></p>
<p><a href="emprunts.php">Emprunts et retours</a></p>
<p><a href="etudiants.php">Gérer les étudiants</a></p>
<p><a href="messages.php">Messages</a></p>

<?php require "../includes/footer.php"; ?>