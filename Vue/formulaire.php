<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations de connexion</title>
    <link rel="stylesheet" href="formulaire.css">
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

    <h1>Informations de connexion</h1>
    <p class="intro-text">Veuillez remplir les informations suivantes pour créer un couvert.</p>
    
    <form id="registration-form" method="POST" action="../Modele/enregistrer_badge.php">
        <h1>Informations de connexion</h1>
    <p class="intro-text">Veuillez remplir les informations suivantes pour créer un couvert.</p>

    <form id="registration-form" method="POST" action="enregistrer_badge.php">
        <h2>Informations personnelles</h2>
        
        <div class="form-group">
            <h3>Nom</h3>
            <input type="text" id="name" name="name" required placeholder="Entrez votre nom">
        </div>
        
        <div class="form-group">
            <h3>Prénom</h3>
            <input type="text" id="first_name" name="first_name" required placeholder="Entrez votre prénom">
        </div>
        
        <div class="form-group">
            <h3>Email</h3>
            <input type="email" id="email" name="email" required placeholder="exemple@email.com">
        </div>
        
        <div class="form-group">
            <h3>Confirmer l'email</h3>
            <input type="email" id="confirm_email" name="confirm_email" required placeholder="Confirmez votre email">
        </div>
        
        <div class="form-group">
            <h3>Mot de passe</h3>
            <input type="password" id="password" name="password" required placeholder="Créez un mot de passe">
        </div>
        
        <div class="form-group">
            <h3>Confirmer le mot de passe</h3>
            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirmez votre mot de passe">
        </div>
        
        <h2>Informations de connexion</h2>
        
        <div class="form-group">
            <h3>Nom d'utilisateur</h3>
            <input type="text" id="username" name="username" required placeholder="Choisissez un nom d'utilisateur">
        </div>

        <div class="form-group">
            <h3>Numéro de téléphone</h3>
            <input type="text" id="phone" name="phone" required placeholder="Entrez votre numéro de téléphone">
        </div>
        <div class="form-group">
            <h3>Adresse</h3>
            <input type="text" id="address" name="address" required placeholder="Entrez votre adresse">
        </div>
        <h2>Informations supplémentaires</h2>
        <div class="form-group">
            <h3>Date de naissance</h3>
            <input type="text" id="birth_date" name="birth_date" required placeholder="JJ/MM/AAAA">
        </div>
        <div class="form-group">
            <h3>Genre</h3>
            <select id="gender" name="gender" required>
                <option value="">Sélectionnez votre genre</option>
                <option value="male">Homme</option>
                <option value="female">Femme</option>
                <option value="other">Autre</option>
            </select>
        </div> 
        <div class="form-group">
            <h3>Ville</h3>
            <input type="text" id="city" name="city" required placeholder="Entrez votre ville">
        </div>
        <div class="form-group">
            <h3>Code postal</h3>
            <input type="text" id="postal_code" name="postal_code" required placeholder="Entrez votre code postal">
        </div>
        <div class="form-group">
            <h3>Pays</h3>
            <input type="text" id="country" name="country" required placeholder="Entrez votre pays">
        </div>
        <h2>Préférences de notification</h2>
        <div class="form-group">
            <h3>Préférences de notification</h3>
            <select id="notification_preferences" name="notification_preferences" required>
                <option value="">Sélectionnez vos préférences de notification</option>
                <option value="email">Email</option>
                <option value="sms">SMS</option>
                <option value="push">Notifications push</option>
            </select>
        </div>
        <h2>Informations de facturation</h2>
        <div class="form-group">
            <h3>Numéro de carte de crédit</h3>
            <input type="text" id="credit_card_number" name="credit_card_number" required placeholder="Entrez votre numéro de carte de crédit">
        </div>
        <div class="form-group">
            <h3>Date d'expiration de la carte</h3>
            <input type="text" id="credit_card_expiry" name="credit_card_expiry" required placeholder="MM/AA">
        </div>
        <div class="form-group">
            <h3>Code de sécurité de la carte</h3>
            <input type="text" id="credit_card_cvc" name="credit_card_cvc" required placeholder="Entrez le code de sécurité (CVC)">
        </div>
        <h2>Préférences de communication</h2>
        
        <div class="checkbox-item">
            <input type="checkbox" id="newsletter" name="newsletter">
            <label for="newsletter">Je souhaite recevoir la newsletter</label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="terms" name="terms" required>
            <label for="terms">J'accepte les <a href="#">conditions d'utilisation</a></label>
        </div>
        
        <button type="submit" class="button">CRÉER UN COUVERT</button>
        <button onclick="window.location.href='connexion.php'" type="reset" class="button" style="background-color: #e74c3c;">Connexion</button>
    </form>

    <footer class="footer">
        <div class="a">
            <h2>AeroBadge</h2>
            <p>La solution professionnelle pour la création de badges d'identification d'aéroport.</p>
        </div>
        <div class="a">
            <h2>Liens utiles</h2>
            <a href="#">Accueil</a>
            <a href="modeles.php">Modèles</a>
            <a href="professionnels.php">Professionnels</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="a">
            <h2>Contact</h2>
            <p><img src="../images/ic.png" alt="Contact" />Aéroport de Marrakech, Maroc</p>
            <p><img src="../images/phone.png" alt="Téléphone" />+212 5 24 44 44 44</p>
            <p><img src="../images/email.png" alt="Email" />contact@aerobadge.com</p>
        </div>
        <p class="footer-text">© 2025 AéroBadge. Tous droits réservés.</p>
    </footer>
    <script src="../Controlleur/formulaire.js"></script>

</body>
</html>
