<?php
session_start();
include_once "./config/db.php";
$stmt = $pdo->query("SELECT * FROM boites LIMIT 4");
$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Association Aide et Secours - Accueil</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">Parrainage des orphelins au Maroc et en Afrique</h1>
                <p class="hero-subtitle">
                    Aidez-nous à transformer la vie des enfants orphelins en leur offrant un avenir meilleur 
                    grâce à votre soutien et votre générosité.
                </p>
                <a href="reveir.php" class="btn btn-hero">Faire un don</a>
            </div>
            <div class="hero-image">
                <img src="placeholder.svg" alt="Mère et enfant" class="hero-img">
            </div>
        </div>
    </section>

    <!-- Donation Boxes Section -->
    <section class="donation-boxes">
        <div class="container">
            <h2 class="section-title">Boîtes de dons</h2>
            <div class="boxes-grid">
            <?php foreach ($donations as $don): ?>
        <div class="donation-card">
            <img src="placeholder.svg" alt="Don" class="card-image">
            <div class="card-content">
                <h3 class="card-title"><?= htmlspecialchars($don['nom']) ?></h3>
                <p class="card-description"><?= htmlspecialchars($don['description']) ?></p>
                <div class="card-price">
                    <?= number_format($don['montant_collecte'], 2) ?> DH collectés / 
                    <?= number_format($don['objectif_financier'], 2) ?> DH
                </div>
                <a class="btn btn-donate" href="formileur.php?id=<?= (int)$don['id_boite'] ?>">Faire un don</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

            <div class="section-footer">
                <a class="btn btn-view-all" href="reveir.php">Voir tout</a>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission">
        <div class="container">
            <div class="mission-content">
                <div class="mission-text">
                    <h2 class="mission-title">Notre mission</h2>
                    <p class="mission-description">
                        Nous nous engageons à améliorer la vie des orphelins et des familles dans le besoin 
                        à travers le Maroc et l'Afrique. Notre association travaille sans relâche pour 
                        fournir un soutien éducatif, médical et social à ceux qui en ont le plus besoin.
                    </p>
                    <ul class="mission-points">
                        <li>Parrainage d'orphelins</li>
                        <li>Aide aux familles démunies</li>
                        <li>Programmes éducatifs</li>
                        <li>Soins de santé</li>
                    </ul>
                </div>
                <div class="mission-illustration">
                    <svg viewBox="0 0 400 300" class="illustration">
                        <circle cx="200" cy="150" r="100" fill="#e0f2fe" opacity="0.5"/>
                        <circle cx="180" cy="120" r="20" fill="#059669"/>
                        <circle cx="220" cy="120" r="20" fill="#059669"/>
                        <circle cx="200" cy="180" r="25" fill="#f59e0b"/>
                        <path d="M150 200 Q200 250 250 200" stroke="#059669" stroke-width="3" fill="none"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Beneficiaries Section -->
    <section class="beneficiaries">
        <div class="container">
            <h2 class="section-title">Connaissez les bénéficiaires</h2>
            <div class="beneficiaries-grid">
                <div class="beneficiary-card">
                    <img src="placeholder.svg" alt="Bénéficiaire 1" class="beneficiary-image">
                </div>
                <div class="beneficiary-card">
                    <img src="placeholder.svg" alt="Bénéficiaire 2" class="beneficiary-image">
                </div>
                <div class="beneficiary-card">
                    <img src="placeholder.svg" alt="Bénéficiaire 3" class="beneficiary-image">
                </div>
                <div class="beneficiary-card">
                    <img src="placeholder.svg" alt="Bénéficiaire 4" class="beneficiary-image">
                </div>
                <div class="beneficiary-card">
                    <img src="placeholder.svg" alt="Bénéficiaire 5" class="beneficiary-image">
                </div>
                <div class="beneficiary-card">
                    <img src="placeholder.svg" alt="Bénéficiaire 6" class="beneficiary-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-number">1,500+</div>
                    <div class="stat-label">Enfants aidés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="stat-number">800+</div>
                    <div class="stat-label">Familles soutenues</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-number">2,000+</div>
                    <div class="stat-label">Bourses d'études</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">5,000+</div>
                    <div class="stat-label">Bénéficiaires</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Children Contributions Section -->
    <section class="contributions">
        <div class="container">
            <h2 class="section-title">Les contributions relatives de nos enfants</h2>
            <div class="contributions-grid">
                <div class="contribution-card">
                    <img src="placeholder.svg" alt="Contribution 1" class="contribution-image">
                    <div class="contribution-content">
                        <h3 class="contribution-title">Projets artistiques</h3>
                        <p class="contribution-description">
                            Nos enfants participent à des projets créatifs qui développent leurs talents.
                        </p>
                    </div>
                </div>
                <div class="contribution-card">
                    <img src="placeholder.svg" alt="Contribution 2" class="contribution-image">
                    <div class="contribution-content">
                        <h3 class="contribution-title">Activités sportives</h3>
                        <p class="contribution-description">
                            Le sport fait partie intégrante de l'épanouissement de nos bénéficiaires.
                        </p>
                    </div>
                </div>
                <div class="contribution-card">
                    <img src="placeholder.svg" alt="Contribution 3" class="contribution-image">
                    <div class="contribution-content">
                        <h3 class="contribution-title">Éducation communautaire</h3>
                        <p class="contribution-description">
                            Nos programmes éducatifs renforcent les liens communautaires.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mobile App Section -->
    <section class="mobile-app">
        <div class="container">
            <div class="app-content">
                <div class="app-text">
                    <h2 class="app-title">Notre application mobile</h2>
                    <p class="app-description">
                        Téléchargez notre application pour suivre vos dons, recevoir des mises à jour 
                        sur nos projets et rester connecté avec notre communauté.
                    </p>
                    <div class="app-buttons">
                        <a href="#" class="app-button">
                            <i class="fab fa-apple"></i>
                            <div>
                                <div class="app-button-text">Télécharger sur</div>
                                <div class="app-button-store">App Store</div>
                            </div>
                        </a>
                        <a href="#" class="app-button">
                            <i class="fab fa-google-play"></i>
                            <div>
                                <div class="app-button-text">Disponible sur</div>
                                <div class="app-button-store">Google Play</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="app-phones">
                    <div class="phone-mockup">
                        <img src="placeholder.svg" alt="App Screenshot 1" class="phone-screen">
                    </div>
                    <div class="phone-mockup">
                        <img src="placeholder.svg" alt="App Screenshot 2" class="phone-screen">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>