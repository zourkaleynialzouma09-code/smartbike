<?php
require_once 'db_connection.php';
require_once 'functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    include 'header.php';
    echo '<main class="page-container"><p class="error">Aucun vélo valide sélectionné.</p></main>';
    include 'footer.php';
    exit;
}

$stmt = $conn->prepare('SELECT id, nom, description, prix, image_path FROM velos WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$velo = $stmt->get_result()->fetch_assoc();
$stmt->close();

include 'header.php';
?>

<main class="page-container">
    <?php if ($velo): ?>
        <h1><?= e($velo['nom']) ?></h1>

        <div class="velo-details">
            <img src="<?= e($velo['image_path']) ?>" alt="<?= e($velo['nom']) ?>">
            <p><strong>Description :</strong> <?= e($velo['description']) ?></p>
            <p><strong>Prix :</strong> <?= number_format((float) $velo['prix'], 2, ',', ' ') ?> €</p>
            <a href="commander.php?velo_id=<?= (int) $velo['id'] ?>" class="btn">Commander</a>
        </div>
    <?php else: ?>
        <p class="error">Le vélo demandé n'existe pas.</p>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>