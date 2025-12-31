const modalMessages = [
  `🔹 <b>Badge Permanent :</b><br>Validité maximale de 3 ans.<br><b>Prix total :</b> 62,40 €`,
  `🔹 <b>Titre de Circulation Accompagné :</b><br>Valable 15 jours sur 6 mois.<br><b>Prix total :</b> 7,20 €`,
  `🔹 <b>Titre de Circulation Temporaire :</b><br>Valide 5 jours.<br><b>Prix total :</b> 7,20 €`,
  `🔹 <b>Accès Véhicule Annuel :</b><br>Valable jusqu'au 31 décembre.<br><b>Prix total :</b> 26,40 €`,
  `🔹 <b>Accès Véhicule Temporaire :</b><br>Durée maximale 5 jours.<br><b>Prix total :</b> 4,20 €`,
  `🔹 <b>Carte Professionnelle :</b><br>Commande par l'employeur.<br><b>Prix total :</b> 7,20 €`,
  `🔹 <b>Carte d'Accès Côté Ville :</b><br>Accès zone côté ville.<br><b>Prix total :</b> 62,40 €`,
  `🔹 <b>Formation Sûreté :</b><br>Formation obligatoire.<br><b>Prix total :</b> 60,00 €`,
  `🔹 <b>Permis Piste :</b><br>Habilitation conduite zone piste.<br><b>Prix total :</b> 38,40 €`
];

// Ouvre le modal
function openModal(index) {
  const modal = document.getElementById("modal");
  const modalText = document.getElementById("modal-text");
  if (!modal || !modalText) return;
  modalText.innerHTML = modalMessages[index] || "Information non disponible.";
  modal.style.display = "block";
}

// Ferme le modal
function closeModal() {
  const modal = document.getElementById("modal");
  if (modal) modal.style.display = "none";
}

// Changer la quantité pour le badge correspondant
function changerQuantite(delta, button) {
  // Cherche la span .quantite-valeur dans le même conteneur
  const conteneur = button.closest('.quantite-controls');
  const valeurSpan = conteneur.querySelector('.quantite-valeur');
  let valeur = parseInt(valeurSpan.textContent);
  valeur += delta;
  if (valeur < 1) valeur = 1;
  valeurSpan.textContent = valeur;
}

// Initialisation après chargement
document.addEventListener('DOMContentLoaded', function() {
  // Boutons "Plus d'infos"
  const openModalButtons = document.querySelectorAll(".open-modal");
  openModalButtons.forEach((button, index) => {
    button.addEventListener("click", () => openModal(index));
  });

  // Fermeture modal clic extérieur
  window.addEventListener("click", function(event) {
    const modal = document.getElementById("modal");
    if (modal && event.target === modal) closeModal();
  });
});
