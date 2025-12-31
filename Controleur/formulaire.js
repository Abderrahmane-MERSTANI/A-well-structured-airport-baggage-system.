// Controlleur/formulaireController.js

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("registration-form");
    if (!form) {
        console.error("❌ Formulaire introuvable !");
        return;
    }

    form.addEventListener("submit", function(event) {
        event.preventDefault(); // Empêche l'envoi classique du formulaire

        const formData = new FormData(this);

        fetch("../Modele/enregistrer_badge.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log("✅ Compte créé avec succès !");
                // Redirection automatique après un court délai
                setTimeout(() => {
                    window.location.href = "modeles.php";
                }, 800);
            } else {
                console.error("❌ Erreur :", data.message);
                alert("Erreur : " + data.message);
            }
        })
        .catch(error => {
            console.error("⚠️ Erreur réseau :", error);
            alert("Erreur réseau : " + error);
        });
    });
});
