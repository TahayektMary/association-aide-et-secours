<?php
// Copiez ce fichier en db.php et mettez les identifiants donnés par votre hébergeur
try {
    $pdo = new PDO('mysql:host=localhost;dbname=NOM_BASE;charset=utf8mb4', 'UTILISATEUR', 'MOT_DE_PASSE', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('Connexion à la base impossible.');
}
