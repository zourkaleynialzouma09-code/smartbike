<?php
require_once 'db_connection.php';
require_once 'functions.php';

$stmt = $conn->prepare('SELECT id, nom, description, prix, image_path FROM velos ORDER BY id ASC');
$stmt->execute();
$result = $stmt->get_result();

include 'header.php';
?>

<main>
    <h1>Nos vélos</h1>

    <div class="produits">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <article class="produit">
                    <img src="<?= e($row['image_path']) ?>" alt="<?= e($row['nom']) ?>">
                    <h2><?= e($row['nom']) ?></h2>
                    <p><?= e($row['description']) ?></p>
                    <p><strong>Prix :</strong> <?= number_format((float) $row['prix'], 2, ',', ' ') ?> €</p>

                    <a href="velo.php?id=<?= (int) $row['id'] ?>" class="btn">Plus d'infos</a>
                    <a href="commander.php?velo_id=<?= (int) $row['id'] ?>" class="btn">Commander</a>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Aucun vélo disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</main>

<?php
$stmt->close();
include 'footer.php';
?>
