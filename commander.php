<?php

// Inclure une fois la configuration de la base de données
require_once 'db_connection.php';

// Initialiser les variables pour les erreurs et les messages
$success_message = "";
$error_message = "";

// Si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $velo_id = intval($_POST['velo_id']);
    $nom = htmlspecialchars(trim($_POST['nom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Vérifier que tous les champs nécessaires sont remplis
    if (!empty($velo_id) && !empty($nom) && !empty($prenom) && !empty($email) && !empty($message)) {
        // Préparer la requête pour insérer les données dans la table commandes
        $sql = "INSERT INTO smartbike.commandes (velo_id, nom, prenom, email, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("issss", $velo_id, $nom, $prenom, $email, $message);

            if ($stmt->execute()) {
                $success_message = "Votre commande a été enregistrée avec succès!";
            } else {
                $error_message = "Erreur lors de l'enregistrement de votre commande: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error_message = "Erreur de préparation de la requête.";
        }
    } else {
        $error_message = "Veuillez remplir tous les champs.";
    }
}

// ✅ Correction ici : suppression de la virgule après 'nom'
$sql_velos = "SELECT id, nom FROM smartbike.velos";
$result_velos = $conn->query($sql_velos);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commander - SmartBike</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Commander un vélo</h1>

        <?php if (!empty($success_message)): ?>
            <p class="success"><?= $success_message ?></p>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <p class="error"><?= $error_message ?></p>
        <?php endif; ?>

        <form action="commander.php" method="POST">
            <label for="velo_id">Sélectionnez un vélo :</label>
            <select name="velo_id" id="velo_id" required>
                <option value="">-- Choisissez un vélo --</option>
                <?php if ($result_velos && $result_velos->num_rows > 0): ?>
                    <?php while ($row = $result_velos->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nom']) ?></option>
                    <?php endwhile; ?>
                <?php else: ?>
                    <option value="">Aucun vélo disponible</option>
                <?php endif; ?>
            </select>

            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" maxlength="50" required>

            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" maxlength="50" required>

            <label for="email">Email :</label>
            <input type="email" name="email" id="email" maxlength="255" required>

            <label for="message">Message :</label>
            <textarea name="message" id="message" rows="5" required></textarea>

            <button type="submit">Envoyer</button>
        </form>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
