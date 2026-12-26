<?php
session_start();
include_once "./config/db.php";
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST['nom'] ?? '';
   
    $email = $_POST['email'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $age = $_POST['age'] ?? '';
    $sexe = $_POST['sexe'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirm_mdp = $_POST['confirm_mdp'] ?? '';

    if ($mot_de_passe !== $confirm_mdp) {
        $message = "⚠️ Les mots de passe ne correspondent pas.";
    } else {
        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO utilisateurs (nom, email, numero_tel, age, sexe, mot_de_passe)
                    VALUES (:nom, :email, :numero, :age, :sexe, :mot_de_passe)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':numero' => $numero,
                ':age' => $age,
                ':sexe' => $sexe,
                ':mot_de_passe' => $hashed_password,
                
            ]);

            $message = "✅ Compte créé avec succès !";

            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $message = $e->getCode() === '23000' ? "❌ Cet email est déjà utilisé." : "❌ Une erreur est survenue.";
        }
    }
}

?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Association Aide et Secours - Créer un compte</title>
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

        <!-- Right Section with Form -->
        <section class="form-section">
        <div class="form-container">
        <h2>Créer un compte</h2>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Nom *</label>
                <input type="text" name="nom" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Numéro de portable *</label>
                <input type="tel" name="numero" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Âge *</label>
                <input type="number" name="age" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Sexe *</label>
                <div class="radio-group">
                    <label><input type="radio" name="sexe" value="feminin" required> Féminin</label>
                    <label><input type="radio" name="sexe" value="male" required> Mâle</label>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Mot de passe *</label>
                <input type="password" name="mot_de_passe" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Confirmer mot de passe *</label>
                <input type="password" name="confirm_mdp" class="form-input" required>
            </div>

            <button type="submit" class="btn-submit">Créer un nouveau compte</button>

            <div class="form-footer">
                <span>Vous avez déjà un compte ?</span>
                <a href="login.php">Se connecter</a>
            </div>
        </form>
    </div>
        </section>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>