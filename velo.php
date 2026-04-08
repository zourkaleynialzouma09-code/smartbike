<?php

// Inclure une fois la configuration de la base de données
require_once 'db_connection.php';

// Vérifier si un ID est passé en paramètre
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Requête pour récupérer les détails du vélo
    $sql = "SELECT * FROM smartbike.velos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $velo = $result->fetch_assoc();
} else {
    echo "Aucun vélo sélectionné.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($velo['nom']) ?> - Détails</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1><?= htmlspecialchars($velo['nom']) ?></h1>
        <div class="velo-details">
            <img src="<?= htmlspecialchars($velo['image_path']) ?>" alt="<?= htmlspecialchars($velo['nom']) ?>">
            <p><strong>Description:</strong> <?= htmlspecialchars($velo['description']) ?></p>
            <p><strong>Prix:</strong> <?= htmlspecialchars($velo['prix']) ?> €</p>
            <a href="commander.php?velo_id=<?= $velo['id'] ?>" class="btn">Commander</a>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
