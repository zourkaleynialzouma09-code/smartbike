<?php 
include 'header.php'; 
require_once 'db_connection.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    // Récupération des données du formulaire 
    $nom = $_POST['nom']; 
    $prenom = $_POST['prenom']; 
    $email = $_POST['email']; 
    $message = $_POST['message']; 

    // Préparation de la requête SQL sécurisée 
    $stmt = $conn->prepare("INSERT INTO smartbike.contacts (nom, prenom, email, message) VALUES (?, ?, ?, ?)"); 
    $stmt->bind_param("ssss", $nom, $prenom, $email, $message); 

    // Exécution de la requête 
    if ($stmt->execute()) { 
        echo "<p>Merci pour votre message, $prenom !</p>"; 
    } else { 
        echo "<p>Une erreur est survenue. Veuillez réessayer.</p>"; 
    } 

    // Fermeture de la requête préparée 
    $stmt->close(); 
} 
?> 

<main> 
    <h1>Contactez-nous</h1> 
    <form method="POST" action="contact.php"> 
        <label for="nom">Nom :</label> 
        <input type="text" name="nom" id="nom" required> 
        <label for="prenom">Prénom :</label> 
        <input type="text" name="prenom" id="prenom" required> 
        <label for="email">Email :</label> 
        <input type="email" name="email" id="email" required> 
        <label for="message">Message :</label> 
        <textarea name="message" id="message"></textarea> 
        <button type="submit">Envoyer</button> 
    </form> 
    <section class="map"> 
        <h2>Notre adresse</h2> 
        <!-- Intégration de la carte Google Maps --> 
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2524.403845755253!2d2.235399776164969!3d48.88743549866246!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66537d0fd396d%3A0x2a28048257f6cbe6!2s20%20Bis%20Jardins%20Boieldieu%2C%2092800%20Puteaux!5e1!3m2!1sfr!2sfr!4v1733848929829!5m2!1sfr!2sfr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section> 
</main> 

<?php include 'footer.php'; ?>

	

