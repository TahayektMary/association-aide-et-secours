<?php
session_start();
include_once "./config/db.php";

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (!$email) {
        $erreur = "Email invalide.";
    }


    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
       
        if (password_verify($mot_de_passe, $user['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['user_name'] = $user['nom'];
           
            $_SESSION['user_email'] = $user['email'];

            
            header('Location:./index.php');
            exit;
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}


?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Association Aide et Secours - Se connecter</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Left Section with Logo -->
        <section class="logo-section-main">
            <div class="logo-container">
                <div class="logo-symbol">
                    <svg viewBox="0 0 200 200" class="logo-svg">
                        <!-- Hands protecting wheat symbol -->
                        <g transform="translate(100,100)">
                            <!-- Left hand -->
                            <path d="M-40 30 Q-50 10 -35 5 Q-20 0 -15 20 L-15 50 Q-15 60 -25 60 L-35 60 Q-45 60 -45 50 Z" fill="white"/>
                            <!-- Right hand -->
                            <path d="M15 20 Q20 0 35 5 Q50 10 40 30 L40 60 Q40 70 30 70 L20 70 Q10 70 10 60 Z" fill="white"/>
                            <!-- Wheat stem -->
                            <line x1="0" y1="-60" x2="0" y2="20" stroke="white" stroke-width="3"/>
                            <!-- Wheat grains -->
                            <g stroke="white" stroke-width="2" fill="none">
                                <line x1="-8" y1="-50" x2="8" y2="-50"/>
                                <line x1="-8" y1="-40" x2="8" y2="-40"/>
                                <line x1="-8" y1="-30" x2="8" y2="-30"/>
                                <line x1="-8" y1="-20" x2="8" y2="-20"/>
                                <line x1="-8" y1="-10" x2="8" y2="-10"/>
                                <line x1="-8" y1="0" x2="8" y2="0"/>
                            </g>
                            <!-- Wheat head -->
                            <circle cx="0" cy="-65" r="4" fill="white"/>
                            <circle cx="-6" cy="-60" r="3" fill="white"/>
                            <circle cx="6" cy="-60" r="3" fill="white"/>
                        </g>
                    </svg>
                </div>
                <div class="logo-text-main">
                    <div class="arabic-text">جمعية المعون والإغاثة</div>
                    <div class="french-text">ASSOCIATION AIDE ET SECOURS</div>
                </div>
            </div>
        </section>

        <!-- Right Section with Login Form -->
        <section class="form-section">
            <div class="form-container">
                <h2 class="form-title">Se connecter</h2>
                <?php if ($erreur): ?><p class="message"><?= $erreur ?></p><?php endif; ?>
                <form class="login-form" method="POST" action="./login.php">
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-input" placeholder="Email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Mot de passe *</label>
                        <input type="password" name="mot_de_passe" class="form-input" placeholder="••••••••••••••" required>
                    </div>

                    <div class="forgot-password">
                        <a href="#" class="forgot-link">mot de passe oublié ?</a>
                    </div>

                    <button type="submit" class="btn btn-submit">Se connecter</button>

                    <div class="form-footer">
                        <span>Vous n'avez pas de compte ? </span>
                        <a href="signup.php" class="register-link">Créer un compte</a>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>