<?php
require_once 'db_connection.php';
require_once 'functions.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(clean_text($_POST['email'] ?? '', 150));
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $animal_prefere = clean_text($_POST['animal_prefere'] ?? '', 100);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Adresse email invalide.';
    } elseif (empty($mot_de_passe) || strlen($animal_prefere) < 2) {
        $error_message = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $conn->prepare(
            'SELECT id, nom, prenom, email, mot_de_passe, animal_prefere
             FROM utilisateurs
             WHERE email = ?'
        );

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $utilisateur = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (
            $utilisateur &&
            password_verify($mot_de_passe, $utilisateur['mot_de_passe']) &&
            mb_strtolower($animal_prefere) === mb_strtolower($utilisateur['animal_prefere'])
        ) {
            $_SESSION['utilisateur_id'] = (int) $utilisateur['id'];
            $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
            $_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
            $_SESSION['utilisateur_email'] = $utilisateur['email'];

            header('Location: index.php');
            exit;
        }

        $error_message = 'Identifiants incorrects.';
    }
}

include 'header.php';
?>

<main class="page-container">
    <h1>Connexion utilisateur</h1>
    <p class="intro-text">
        Connectez-vous avec votre email, votre mot de passe et l’animal préféré renseigné à l’inscription.
    </p>

    <?php if ($error_message): ?>
        <p class="error"><?= e($error_message) ?></p>
    <?php endif; ?>

    <form action="connexion.php" method="POST" novalidate>
        <label for="email">Email :</label>
        <input type="email" name="email" id="email" maxlength="150" required>

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" name="mot_de_passe" id="mot_de_passe" required>

        <label for="animal_prefere">Animal préféré :</label>
        <input type="text" name="animal_prefere" id="animal_prefere" maxlength="100" required>

        <button type="submit">Se connecter</button>
    </form>
</main>

<?php include 'footer.php'; ?>