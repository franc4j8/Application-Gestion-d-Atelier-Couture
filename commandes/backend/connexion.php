<?php
try {
    // Connexion à la base de données avec des options sécurisées
    $db = new PDO('mysql:host=localhost;dbname=couture', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Activation de l'exception pour les erreurs
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Mode de récupération des résultats en tableau associatif
        PDO::ATTR_EMULATE_PREPARES => false // Désactivation de la préparation simulée
    ]);


} catch (PDOException $e) {
    // Gestion des erreurs avec plus de détails
    echo "Échec de la connexion à la base de données : " . $e->getMessage();
    exit();
}
?>
