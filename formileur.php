<?php
session_start();
include_once "./config/db.php";

$nom = $_SESSION['user_name'] ?? '';
$email = $_SESSION['user_email'] ?? '';



if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$id = $_GET["id"] ?? null;
if (!$id || !is_numeric($id)) {
    echo "❌ Erreur: ID invalide.";
    exit();
}

$message = "";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_SESSION['user_name'] ?? '';
    $email = $_SESSION['user_email'] ?? '';
    $type = $_POST['type_parrainage'] ?? '';
    $montant = $_POST['montant'] ?? '';
    $id_utilisateur = $_SESSION['user_id'] ?? '';


    if (!empty($nom) && !empty($email) && !empty($type) && !empty($montant) && !empty($id_utilisateur) && !empty($id) && in_array($montant, ['500', '600', '700'], true)) {
        $stmt = $pdo->prepare("
            INSERT INTO parrainages (type, montant, id_utilisateur, id_boite, nom, gmail)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $type,
            $montant,
            $id_utilisateur,
            $id,
            $nom,
            $email
        ]);
        header("Location:./index.php");
        exit;
    } else {
        $message = " Tous les champs sont obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Parrainage</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="main-container">
        <div class="background-section">
            <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-eZFNJ7uCCDQEpdRWoAtBZpYZNb93kh.png" alt="Enfant souriant" class="background-image">
            <div class="background-overlay"></div>
        </div>

        <div class="form-section">
            <div class="form-container">
                <h1 class="form-title">Formulaire de Parrainage</h1>
                <p class="form-subtitle">
                    Chaque don fait une différence. Merci pour votre générosité.
                </p>

                <?php if ($message): ?>
                    <p style="font-weight: bold; color: red;"><?= $message ?></p>
                <?php endif; ?>

                <form class="sponsorship-form" method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nom <span class="required">*</span></label>
                            <input type="text" class="form-input" name="nom" value="<?= htmlspecialchars($nom) ?>" required readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="required">*</span></label>
                        <input type="email" class="form-input" name="email" value="<?= htmlspecialchars($email) ?>" required readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Type de parrainage <span class="required">*</span></label>
                        <div class="select-wrapper">
                            <select class="form-select" name="type_parrainage" required>
                                <option value="">Sélectionnez un type</option>
                                <option value="boite_ekram">Boîte Ekram</option>
                                <option value="boite_chifae">Boîte Chifae</option>
                                <option value="boite_eawae">Boîte Eawae</option>
                                <option value="boite_itkan">Boîte Itkan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Montant <span class="required">*</span></label>
                        <div class="radio-group">
                            <label><input type="radio" name="montant" value="500" required> 500 MAD</label>
                            <label><input type="radio" name="montant" value="600"> 600 MAD</label>
                            <label><input type="radio" name="montant" value="700"> 700 MAD</label>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-heart"></i> Faire un Don
                    </button>
                </form>

                <div class="form-footer">
                    <p class="security-note">
                        <i class="fas fa-shield-alt"></i> Vos informations sont sécurisées.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
