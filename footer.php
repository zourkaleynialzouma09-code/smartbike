<?php
require_once 'functions.php';
?>

<footer>
    <section class="legal-banner">
        <h2>Mentions légales et RGPD</h2>

        <?php if (is_logged_in()): ?>
            <p>
                Vous êtes connecté à votre espace Smartbike. Les données de votre compte sont utilisées pour
                l’identification, le suivi des commandes et la sécurisation de l’accès utilisateur.
            </p>
            <p>
                Conformément au RGPD, vous pouvez demander l’accès, la rectification ou la suppression de vos
                données personnelles en contactant Smartbike à l’adresse contact@smartbike.com.
            </p>
        <?php else: ?>
            <p>
                Smartbike collecte uniquement les informations nécessaires au fonctionnement du site :
                demandes de contact, commandes et création de compte utilisateur.
            </p>
            <p>
                En créant un compte ou en utilisant les formulaires, vous acceptez que vos données soient
                traitées dans le cadre de la relation commerciale avec Smartbike.
            </p>
        <?php endif; ?>
    </section>

    <div class="footer-info">
        <p>&copy; 2026 Smartbike - Tous droits réservés.</p>
        <p>Adresse : 20 Bis Jardins Boieldieu, 92800 Puteaux</p>
        <p>Téléphone : +33 1 23 45 67 89</p>
        <p>Email : contact@smartbike.com</p>
    </div>

    <div class="social-media">
        <a href="#"><img src="images/facebook-icon.png" alt="Facebook"></a>
        <a href="#"><img src="images/instagram-icon.jpeg" alt="Instagram"></a>
        <a href="#"><img src="images/x-icon.png" alt="X"></a>
    </div>
</footer>

</body>
</html>
