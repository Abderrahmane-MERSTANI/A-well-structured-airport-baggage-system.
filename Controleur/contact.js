// contact.js

document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form");

  form.addEventListener("submit", (event) => {
    event.preventDefault(); // Empêche le rechargement immédiat

    console.log("Message envoyé avec succès !"); // message console

    // 🔹 Crée dynamiquement un message visible pour l'utilisateur
    const messageBox = document.createElement("div");
    messageBox.textContent = "✅ Votre message a été envoyé avec succès !";
    messageBox.classList.add("success-message");

    // Ajoute le message avant le formulaire
    form.parentNode.insertBefore(messageBox, form);

    // 🔹 Envoie le formulaire (facultatif)
    fetch(form.action, {
      method: "POST",
      body: new FormData(form)
    }).then(() => {
      // 🔹 Attend un peu avant de rediriger (2 secondes)
      setTimeout(() => {
        window.location.href = "modeles.php";
      }, 2000);
    }).catch(error => {
      console.error("Erreur lors de l'envoi :", error);
      messageBox.textContent = "❌ Une erreur est survenue lors de l'envoi du message.";
      messageBox.classList.remove("success-message");
      messageBox.classList.add("error-message");
    });
  });
});
