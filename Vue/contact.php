<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous - AéroBadge</title>
    <link rel="stylesheet" href="contact.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <img src="../images/badgelogo.png" alt="Logo AéroBadge">
            <a href="stage.php" class="spanheader">AéroBadge</a>
        </div>
        <nav class="nav-menu">
            <a href="stage.php">Accueil</a>
            <a href="modeles.php">Modèles</a>
            <a href="professionnels.php">Professionnels</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <div class="contact-container">
        <h1>Contactez-nous</h1>
        <p>Vous avez une question ? Remplissez le formulaire ci-dessous et nous vous répondrons rapidement.</p>
        <form action="envoyer_message.php" method="POST">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>

            <label for="email">Adresse e-mail :</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message :</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit" class="button">Envoyer</button>
        </form>
    </div>

    <footer class="footer">
        <div class="a">
            <h2>AeroBadge</h2>
            <p>La solution professionnelle pour la création de badges d'identification d'aéroport.</p>
        </div>
        <div class="a">
            <h2>Liens utiles</h2>
            <a href="stage.php">Accueil</a>
            <a href="modeles.php">Modèles</a>
            <a href="professionnels.php">Professionnels</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="a">
            <h2>Contact</h2>
            <p>Aéroport de Marrakech, Maroc</p>
            <p>+212 5 24 44 44 44</p>
            <p>contact@aerobadge.com</p>
        </div>
        <p class="footer-text">© 2025 AéroBadge. Tous droits réservés.</p>
    </footer>
    <script src="../Controleur/contact.js"></script>
</body>
</html>
