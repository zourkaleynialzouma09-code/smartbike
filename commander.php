<?php
require_once 'db_connection.php';
require_once 'functions.php';

$success_message = '';
$error_message = '';
$selected_velo_id = filter_input(INPUT_GET, 'velo_id', FILTER_VALIDATE_INT) ?: 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $velo_id = filter_input(INPUT_POST, 'velo_id', FILTER_VALIDATE_INT);
    $nom = clean_text($_POST['nom'] ?? '', 100);
    $prenom = clean_text($_POST['prenom'] ?? '', 100);
    $email = strtolower(clean_text($_POST['email'] ?? '', 150));
    $message = clean_text($_POST['message'] ?? '', 1000);

    if (!$velo_id) {
        $error_message = 'Veuillez sélectionner un vélo valide.';
    } elseif (!is_valid_name($nom) || !is_valid_name($prenom)) {
        $error_message = 'Le nom et le prénom doivent être valides.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Adresse email invalide.';
    } elseif (strlen($message) < 5) {
        $error_message = 'Le message doit contenir au moins 5 caractères.';
    } else {
        $check = $conn->prepare('SELECT id FROM velos WHERE id = ?');
        $check->bind_param('i', $velo_id);
        $check->execute();
        $velo_exists = $check->get_result()->fetch_assoc();
        $check->close();

        if (!$velo_exists) {
            $error_message = 'Le vélo sélectionné n’existe pas.';
        } else {
            $stmt = $conn->prepare(
                'INSERT INTO commandes (velo_id, nom, prenom, email, message)
                 VALUES (?, ?, ?, ?, ?)'
            );

            $stmt->bind_param('issss', $velo_id, $nom, $prenom, $email, $message);

            if ($stmt->execute()) {
                $success_message = 'Votre commande a été enregistrée avec succès.';
            } else {
                $error_message = 'Une erreur est survenue lors de l’enregistrement.';
            }

            $stmt->close();
        }
    }
}

$stmt_velos = $conn->prepare('SELECT id, nom FROM velos ORDER BY nom ASC');
$stmt_velos->execute();
$result_velos = $stmt_velos->get_result();

include 'header.php';
?>

<main class="page-container">
    <h1>Commander un vélo</h1>

    <?php if ($success_message): ?>
        <p class="success"><?= e($success_message) ?></p>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <p class="error"><?= e($error_message) ?></p>
    <?php endif; ?>

    <form action="commander.php" method="POST" novalidate>
        <label for="velo_id">Sélectionnez un vélo :</label>
        <select name="velo_id" id="velo_id" required>
            <option value="">-- Choisissez un vélo --</option>

            <?php while ($row = $result_velos->fetch_assoc()): ?>
                <option value="<?= (int) $row['id'] ?>" <?= ((int) $row['id'] === (int) $selected_velo_id) ? 'selected' : '' ?>>
                    <?= e($row['nom']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" maxlength="100" required>

        <label for="prenom">Prénom :</label>
        <input type="text" name="prenom" id="prenom" maxlength="100" required>

        <label for="email">Email :</label>
        <input type="email" name="email" id="email" maxlength="150" required>

        <label for="message">Message :</label>
        <textarea name="message" id="message" rows="5" maxlength="1000" required></textarea>

        <button type="submit">Envoyer la commande</button>
    </form>
</main>

<?php
$stmt_velos->close();
include 'footer.php';
?>