<?php
session_start();
include_once "./config/db.php";
$retour = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $champs = array_map(fn($k) => trim($_POST[$k] ?? ''), ['email', 'nom', 'telephone', 'message']);
    if (filter_var($champs[0], FILTER_VALIDATE_EMAIL) && !in_array('', $champs, true)) {
        $pdo->prepare('INSERT INTO messages (email, nom, telephone, message) VALUES (?, ?, ?, ?)')->execute($champs);
        $retour = 'Votre message a bien été envoyé.';
    } else {
        $retour = 'Veuillez remplir correctement tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Association Aide et Secours - Contactez-nous</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <!-- Hero Banner -->
    <section class="contact-hero">
        <div class="container">
            <h1 class="hero-title">Contactez-nous</h1>
            <p class="hero-subtitle">Contactez-nous pour plus d'informations ou des solutions personnalisées</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-container">
                <!-- Contact Info -->
                <div class="contact-info">
                    <h2 class="info-title">Obtenir des Informations Maintenant</h2>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-text">+212 539 31 85 00</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-text">aidcom@gmail.com</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-text">Complexe Association aide et de secours - Branes 2, Tanger</div>
                    </div>
                    
                    <div class="social-media">
                        <h3 class="social-title">Social Media :</h3>
                        <div class="social-icons">
                            <a href="#" class="social-icon facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-icon twitter"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="contact-form-container">
                    <h2 class="form-title">Entrer en Contact !!</h2>
                    
                    <?php if ($retour): ?><p class="message"><?= $retour ?></p><?php endif; ?>
                    <form class="contact-form" method="POST">
                        <div class="form-group">
                            <input type="email" name="email" class="form-input" placeholder="Email" required>
                        </div>
                        
                        <div class="form-group">
                            <input type="text" name="nom" class="form-input" placeholder="Nom" required>
                        </div>
                        
                        <div class="form-group">
                            <input type="tel" name="telephone" class="form-input" placeholder="Numéro de Téléphone" required>
                        </div>
                        
                        <div class="form-group">
                            <textarea name="message" class="form-textarea" placeholder="Message" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn-submit">Envoyer</button>
                    </form>
                </div>
            </div>
            
            <!-- Map Section -->
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12950.019041307334!2d-5.8134!3d35.7595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd0b875cf04c132d%3A0x76bfc571bfb4e747!2sBranes%2C%20Tangier%2C%20Morocco!5e0!3m2!1sen!2sus!4v1621234567890!5m2!1sen!2sus" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    title="Association Aide et Secours location"
                ></iframe>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>