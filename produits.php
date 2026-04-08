<?php

// Inclure une fois la configuration de la base de données
require_once 'db_connection.php';

// Requête pour récupérer les vélos depuis la base de données
$sql = "SELECT * FROM smartbike.velos";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - SmartBike</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php
    // Inclure le header 
    include 'header.php';
     ?>

    <main>
        <h1>Nos Vélos</h1>
        <div class="produits">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="produit">
                        <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="<?= htmlspecialchars($row['nom']) ?>">
                        <h2><?= htmlspecialchars($row['nom']) ?></h2>
                        <p><?= htmlspecialchars($row['description']) ?></p>
                        <p><strong>Prix:</strong> <?= htmlspecialchars($row['prix']) ?> €</p>
                        <a href="velo.php?id=<?= $row['id'] ?>" class="btn">Plus d'infos</a>
                        <a href="commander.php" class="btn">Commander</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Aucun vélo disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </main>

    <?php 
    
    // Inclure le footer
    include 'footer.php'; 
    
    ?> 
</body>
</html>
