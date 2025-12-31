<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Modèles de Badges</title>
        <link rel="stylesheet" type="text/css" href="modeles.css">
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
    <div class="containerbase">
        <video autoplay muted loop plays-inline class="back">
            <source src="../images/morocco.webm" type="video/webm">
        </video>
        <h1 id="titre">Pouvez-vous choisir votre modèle de badge : </h1>
        <h2 id="sous-titre">Modèles disponibles :</h2>
        <h3 id="sous-titre2">Pour choisir un modèle, cliquez sur le button " Je réserve " :</h3>
        <div class="cont">
            <div class="container4">
                <div class="carte-produit">
                    <img src="../images/1.png" alt="Badge permanent">
                    <div class="contenu">
                        <div class="titre">Badge permanent</div>
                        <div class="description">
                            Maximum 3 ans<br>
                            <button class="open-modal" aria-label="Plus d'informations sur le badge permanent">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur1" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">62,40 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="carte-produit">
                    <img src="../images/2.png" alt="Titre de Circulation Accompagné">
                    <div class="contenu">
                        <div class="titre">Titre de Circulation Accompagné</div>
                        <div class="description">
                            Maximum 15 jours sur une période de 6 mois<br>
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur2" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">7,20 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carte-produit">
                    <img src="../images/3.png" alt="Titre de Circulation Temporaire">
                    <div class="contenu">
                        <div class="titre">Titre de Circulation Temporaire</div>
                        <div class="description">
                            Maximum 5 jours<br>
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur2" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">7,20 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carte-produit">
                    <img src="../images/4.png" alt="Accés Véhicule Annuel">
                    <div class="contenu">
                        <div class="titre">Accés Véhicule Annuel</div>
                        <div class="description">
                            Validité jusqu'au 31 décembre de l'année<br>
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur2" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">26,40 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carte-produit">
                    <img src="../images/5.png" alt="Titre de Circulation Temporaire">
                    <div class="contenu">
                        <div class="titre">Accés Véhicule Temporaire</div>
                        <div class="description">
                            Maximum 5 jours<br>
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur2" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">4,20 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carte-produit">
                    <img src="../images/6.png" alt="Carte Professionnelle">
                    <div class="contenu">
                        <div class="titre">Carte Professionnelle</div>
                        <div class="description">
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur2" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">7,20 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carte-produit">
                    <img src="../images/7.png" alt="Carte d'Accés Coté Ville">
                    <div class="contenu">
                        <div class="titre">Carte d'Accés Coté Ville</div>
                        <div class="description">
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur2" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">62,40 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carte-produit">
                    <img src="../images/8.png" alt="Formation Sureté">
                    <div class="contenu">
                        <div class="titre">Formation Sureté</div>
                        <div class="description">
                            Formation Sureté 11.2.6.2<br>
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span id="valeur2" class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">43,68 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carte-produit">
                    <img src="../images/9.png" alt="Permis Piste">
                    <div class="contenu">
                        <div class="titre">Permis Piste</div>
                        <div class="description">
                            Habilitation à la conduite en Zone Coté Piste<br>
                            <button class="open-modal" aria-label="Plus d'informations sur le titre de circulation">Plus d'infos</button>
                        </div>
                        <div class="bas">
                            <div>
                                <div class="quantite-label">Qté</div>
                                <div class="quantite-controls">
                                    <button class="quantite-btn" onclick="changerQuantite(-1, this)">−</button>
                                    <span class="quantite-valeur">1</span>
                                    <button class="quantite-btn" onclick="changerQuantite(1, this)">+</button>
                                </div>
                            </div>
                            <div>
                                <div class="prix">38,40 €</div>
                                <button class="btn-reserver" onclick="window.location.href='formulaire.php'">JE RÉSERVE</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
            <p><img src="../images/ic.png" alt="Contact" />Aéroport de Marrakech, Maroc</p>
            <p><img src="../images/phone.png" alt="Téléphone" />+212 5 24 44 44 44</p>
            <p><img src="../images/email.png" alt="Email" />contact@aerobadge.com</p>
        </div>
        <p class="footer-text">© 2025 AéroBadge. Tous droits réservés.</p>
    </footer>
    <script>
        function buttonClick() {
            document.getElementById("modal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("modal").style.display = "none";
        }

        function changerQuantite(delta) {
            const valeurElement = document.getElementById("valeur");
            let valeur = parseInt(valeurElement.textContent);
            valeur += delta;
            if (valeur < 1) valeur = 1; 
            valeurElement.textContent = valeur;
        }</script>
    
    <script src="../Controlleur/modeles.js"></script>
</body>

<div id="modal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <p id="modal-text"></p>
  </div>
</div>
</html>
