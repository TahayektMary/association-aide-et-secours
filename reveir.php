<?php
session_start();
include_once "./config/db.php";


$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['id']) && $_GET['id'] !== "All") {
    $categoryId = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM boites WHERE category_id = ?");
    $stmt->execute([$categoryId]);
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->query("SELECT * FROM boites");
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>






<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Association Aide et Secours - Boîtes de Parrainage</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <!-- Hero Banner -->
    <section class="hero-banner">
        <div class="container">
            <h1 class="hero-title">Boîtes de Parrainage</h1>
        </div>
    </section>

   <!-- Donation Tabs -->
<section class="donation-tabs">
    <div class="container">
        <div class="tabs">
        <a href="./reveir.php?id=All" class="tab-btn <?= !isset($_GET['id']) || $_GET['id'] === 'All' ? 'active' : '' ?>">Tous</a>

            <?php foreach ($categories as $index => $category): ?>
                <a href="./reveir.php?id=<?= $category['category_id'] ?>" class="tab-btn <?= ($_GET['id'] ?? '') == $category['category_id'] ? 'active' : '' ?>"><?= htmlspecialchars($category['nom']) ?></a>
            <?php endforeach; ?>
            
        </div>
    </div>
</section>

<!-- Sponsorship Boxes -->
<section class="sponsorship-boxes">
    <div class="container">
        <div class="boxes-grid">
            <?php foreach ($donations as $don): ?>
                <div class="box-card">
                    <div class="box-header">
                        <div class="box-tag">Populaire</div>
                        <div class="box-frame">
                            <div class="arabic-text">صندوق</div> 
                        </div>
                        <h3 class="box-title"><?= htmlspecialchars($don['nom']) ?></h3>
                    </div>
                    <div class="box-content">
                        <div class="price-info">
                            <div class="price">
                                <span class="amount"><?= number_format($don['objectif_financier'], 2) ?> DH</span>
                                <span class="period">objectif</span>
                            </div>
                            <div class="beneficiaries">
                                <span>Montant collecté</span>
                                <span class="count"><?= number_format($don['montant_collecte'], 2) ?> DH</span>
                            </div>
                        </div>
                        <a href="formileur.php?id=<?= $don['id_boite'] ?>" class="btn btn-donate">Faire un don maintenant</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

          

            </section>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>