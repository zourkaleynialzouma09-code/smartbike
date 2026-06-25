<?php
require_once 'db_connection.php';
require_once 'functions.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = clean_text($_POST['nom'] ?? '', 100);
    $prenom = clean_text($_POST['prenom'] ?? '', 100);
    $email = strtolower(clean_text($_POST['email'] ?? '', 150));
    $message = clean_text($_POST['message'] ?? '', 1000);

    if (!is_valid_name($nom) || !is_valid_name($prenom)) {
        $error_message = 'Le nom et le prénom doivent être valides.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Adresse email invalide.';
    } elseif (strlen($message) < 5) {
        $error_message = 'Le message doit contenir au moins 5 caractères.';
    } else {
        $stmt = $conn->prepare(
            'INSERT INTO contacts (nom, prenom, email, message)
             VALUES (?, ?, ?, ?)'
        );

        $stmt->bind_param('ssss', $nom, $prenom, $email, $message);

        if ($stmt->execute()) {
            $success_message = 'Merci pour votre message, ' . $prenom . '.';
        } else {
            $error_message = 'Une erreur est survenue. Veuillez réessayer.';
        }

        $stmt->close();
    }
}

include 'header.php';
?>

<main class="page-container">
    <h1>Contactez-nous</h1>

    <?php if ($success_message): ?>
        <p class="success"><?= e($success_message) ?></p>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <p class="error"><?= e($error_message) ?></p>
    <?php endif; ?>

    <form method="POST" action="contact.php" novalidate>
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" maxlength="100" required>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" maxlength="100" required>

        <label for="email">Email :</label>
        <input type="email" name="email" id="email" maxlength="150" required>

        <label for="message">Message :</label>
        <textarea name="message" id="message" rows="5" maxlength="1000" required></textarea>

        <button type="submit">Envoyer</button>
    </form>
</main>

<?php include 'footer.php'; ?>

	

