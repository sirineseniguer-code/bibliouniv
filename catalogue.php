<?php require "includes/header.php"; ?>
<h1>Catalogue</h1>
<input type="search" id="recherche" placeholder="Titre, auteur ou ISBN">
<section class="cartes" id="resultats"></section>

<script>
const champ = document.querySelector("#recherche");
const zone = document.querySelector("#resultats");

function ajouter(parent, balise, texte) {
  const element = document.createElement(balise);
  element.textContent = texte;
  parent.appendChild(element);
  return element;
}

async function charger() {
  const mot = champ.value;
  const reponse = await fetch("ajax/recherche.php?q=" + encodeURIComponent(mot));
  const livres = await reponse.json();
  if (mot !== champ.value) return;

  zone.innerHTML = "";
  if (livres.length === 0) ajouter(zone, "p", "Aucun livre trouvé.");

  for (const livre of livres) {
    const carte = ajouter(zone, "article", "");
    if (livre.couverture) {
      const image = ajouter(carte, "img", "");
      image.src = "assets/uploads/" + livre.couverture;
      image.alt = livre.titre;
      image.width = 120;
    }
    ajouter(carte, "h3", livre.titre);
    ajouter(carte, "p", livre.auteur);
    ajouter(carte, "p", livre.categorie);
    ajouter(carte, "strong", livre.nb_disponibles > 0 ? "Disponible" : "Indisponible");
  }
}

champ.addEventListener("input", charger);
charger();
</script>
<?php require "includes/footer.php"; ?>