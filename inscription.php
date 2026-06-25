<?php
require_once 'db_connection.php';
require_once 'functions.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = clean_text($_POST['nom'] ?? '', 100);
    $prenom = clean_text($_POST['prenom'] ?? '', 100);
    $email = strtolower(clean_text($_POST['email'] ?? '', 150));
    $animal_prefere = clean_text($_POST['animal_prefere'] ?? '', 100);
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if (!is_valid_name($nom) || !is_valid_name($prenom)) {
        $error_message = 'Le nom et le prénom doivent contenir uniquement des lettres, espaces, apostrophes ou tirets.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Adresse email invalide.';
    } elseif (strlen($animal_prefere) < 2 || strlen($animal_prefere) > 100) {
        $error_message = 'Veuillez renseigner un animal préféré valide.';
    } elseif (strlen($mot_de_passe) < 8) {
        $error_message = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif ($mot_de_passe !== $confirmation) {
        $error_message = 'Les deux mots de passe ne correspondent pas.';
    } else {
        $check = $conn->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $check->bind_param('s', $email);
        $check->execute();
        $existing_user = $check->get_result()->fetch_assoc();
        $check->close();

        if ($existing_user) {
            $error_message = 'Un compte existe déjà avec cette adresse email.';
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, animal_prefere)
                 VALUES (?, ?, ?, ?, ?)'
            );

            $stmt->bind_param('sssss', $nom, $prenom, $email, $hash, $animal_prefere);

            if ($stmt->execute()) {
                $success_message = 'Compte créé avec succès. Vous pouvez maintenant vous connecter.';
            } else {
                $error_message = 'Une erreur est survenue lors de la création du compte.';
            }

            $stmt->close();
        }
    }
}

include 'header.php';
?>

<main class="page-container">
    <h1>Créer un compte</h1>
    <p class="intro-text">Créez votre compte Smartbike pour accéder à l’espace utilisateur.</p>

    <?php if ($success_message): ?>
        <p class="success"><?= e($success_message) ?></p>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <p class="error"><?= e($error_message) ?></p>
    <?php endif; ?>

    <form action="inscription.php" method="POST" novalidate>
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" maxlength="100" required>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" maxlength="100" required>

        <label for="email">Email :</label>
        <input type="email" name="email" id="email" maxlength="150" required>

        <label for="animal_prefere">Animal préféré :</label>
        <input type="text" name="animal_prefere" id="animal_prefere" maxlength="100" required>

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" name="mot_de_passe" id="mot_de_passe" minlength="8" required>

        <label for="confirmation">Confirmer le mot de passe :</label>
        <input type="password" name="confirmation" id="confirmation" minlength="8" required>

        <button type="submit">Créer mon compte</button>
    </form>
</main>

<?php include 'footer.php'; ?>