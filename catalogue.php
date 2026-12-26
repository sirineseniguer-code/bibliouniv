<?php
require "includes/db.php";
require "includes/header.php";
$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll();
?>
<h1>Catalogue</h1>
<input type="search" id="recherche" placeholder="Titre, auteur ou ISBN">

<select id="categorie">
  <option value="0">Toutes les catégories</option>
  <?php foreach ($categories as $c): ?>
    <option value="<?= $c["id"] ?>"><?= htmlspecialchars($c["nom"]) ?></option>
  <?php endforeach; ?>
</select>

<select id="dispo">
  <option value="">Tous</option>
  <option value="1">Disponible</option>
  <option value="0">Indisponible</option>
</select>

<section class="cartes" id="resultats"></section>
<div id="pagination"></div>

<script>
const champ = document.querySelector("#recherche");
const zone = document.querySelector("#resultats");
const pagination = document.querySelector("#pagination");
let page = 1;
let dernier = 0;

function ajouter(parent, balise, texte) {
  const element = document.createElement(balise);
  element.textContent = texte;
  parent.appendChild(element);
  return element;
}

async function charger() {
  const numero = ++dernier;
  const params = new URLSearchParams({
    q: champ.value,
    categorie: document.querySelector("#categorie").value,
    dispo: document.querySelector("#dispo").value,
    page: page
  });
  const reponse = await fetch("ajax/recherche.php?" + params);
  const donnees = await reponse.json();
  if (numero !== dernier) return;

  zone.innerHTML = "";
  if (donnees.livres.length === 0) ajouter(zone, "p", "Aucun livre trouvé.");

  for (const livre of donnees.livres) {
    const carte = ajouter(zone, "article", "");
    if (livre.couverture) {
      const image = ajouter(carte, "img", "");
      image.src = "assets/uploads/" + livre.couverture;
      image.alt = livre.titre;
      image.width = 120;
    }
    const titre = ajouter(carte, "h3", "");
    const lien = ajouter(titre, "a", livre.titre);
    lien.href = "livre.php?id=" + livre.id;
    ajouter(carte, "p", livre.auteur);
    ajouter(carte, "p", livre.categorie);
    ajouter(carte, "strong", livre.nb_disponibles > 0 ? "Disponible" : "Indisponible");
  }

  pagination.innerHTML = "";
  for (let i = 1; i <= donnees.pages; i++) {
    const bouton = ajouter(pagination, "button", i);
    bouton.disabled = i === page;
    bouton.onclick = () => { page = i; charger(); };
  }
}

for (const id of ["#recherche", "#categorie", "#dispo"]) {
  document.querySelector(id).addEventListener("input", () => { page = 1; charger(); });
}
charger();
</script>
<?php require "includes/footer.php"; ?>