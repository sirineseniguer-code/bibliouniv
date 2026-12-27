<?php
require "includes/db.php";
require "includes/header.php";
?>
<h1>Contact</h1>
<p id="reponse"></p>

<form id="contact">
  <p><input name="nom" placeholder="Nom" maxlength="100" required></p>
  <p><input type="email" name="email" placeholder="E-mail" maxlength="100" required></p>
  <p><input name="sujet" placeholder="Sujet" maxlength="150" required></p>
  <p><textarea name="message" placeholder="Message" required></textarea></p>
  <button>Envoyer</button>
</form>

<script>
const form = document.querySelector("#contact");
const zone = document.querySelector("#reponse");

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  const reponse = await fetch("ajax/contact.php", {
    method: "POST",
    body: new FormData(form)
  });
  const donnees = await reponse.json();
  zone.textContent = donnees.message;
  if (donnees.ok) form.reset();
});
</script>
<?php require "includes/footer.php"; ?>