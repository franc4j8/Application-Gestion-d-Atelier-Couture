<?php
include "./connexion.php";

$sql = $db->prepare("SELECT * FROM `client`");
$sql->execute();
$clients = $sql->fetchAll(PDO::FETCH_ASSOC);

// Définir l'encodage UTF-8 pour éviter les problèmes d'affichage
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Clients_" . date('YmdHis') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Ajouter BOM UTF-8 pour éviter les problèmes d'encodage dans Excel
echo "\xEF\xBB\xBF";

// Définir le bon séparateur (essaye "\t" ou ";")
$separator = ";"; 

// En-têtes des colonnes
$colonnes = ['ID', 'Nom Client', 'Email', 'Numéro', 'Localisation','notes sur le client'];
echo implode($separator, $colonnes) . "\r\n";

// Remplir les lignes sans guillemets parasites
foreach ($clients as $clt) {
    $row = [
        $clt['id'],
        $clt['nom_client'],
        $clt['email_client'],
        $clt['num_client'], // Formatage du montant
         
        $clt['adresse_physique'],
        trim($clt['notes_special']), // Suppression des espaces inutiles
    ];
    echo implode($separator, $row) . "\r\n";
}

exit;
?>
