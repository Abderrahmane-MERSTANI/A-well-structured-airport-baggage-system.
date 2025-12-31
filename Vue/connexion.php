<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations de connexion</title>
    <link rel="stylesheet" href="connexion.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <img src="../images/badgelogo.png" alt="Logo AéroBadge">
            <a href="#" class="spanheader">AéroBadge</a>
        </div>
        <nav class="nav-menu">
            <a href="stage.php">Accueil</a>
            <a href="modeles.php">Modèles</a>
            <a href="professionnels.php">Professionnels</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <div class="form-container">
        <h1>Informations de connexion</h1>
        <p class="intro-text">Veuillez remplir les informations suivantes pour vous connecter.</p>

        <form method="POST" action="verifier_connexion.php">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit" class="button">Se connecter</button>
        </form>
        <p style="margin-top: 15px;">Pas encore inscrit ? <a href="formulaire.php">Créez un compte</a></p>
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

</body>
</html>
