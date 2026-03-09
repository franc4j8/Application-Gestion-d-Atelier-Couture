<?php
include "./connexion.php";

$sql = $db->prepare("SELECT client.id, client.nom_client, modele, montant, percu, date_livraison, description, etat FROM commandes JOIN client ON commandes.client_id = client.id");
$sql->execute();
$commandes = $sql->fetchAll(PDO::FETCH_ASSOC);

// Définir l'encodage UTF-8 pour éviter les problèmes d'affichage
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Commandes_" . date('YmdHis') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Ajouter BOM UTF-8 pour éviter les problèmes d'encodage dans Excel
echo "\xEF\xBB\xBF";

// Définir le bon séparateur (essaye "\t" ou ";")
$separator = ";"; 

// En-têtes des colonnes
$colonnes = ['ID', 'Nom Client', 'Modèle', 'Montant', 'Perçu', 'Date de Livraison', 'Description', 'État'];
echo implode($separator, $colonnes) . "\r\n";

// Remplir les lignes sans guillemets parasites
foreach ($commandes as $cmd) {
    $row = [
        $cmd['id'],
        $cmd['nom_client'],
        $cmd['modele'],
        number_format($cmd['montant'], 2, '.', ''), // Formatage du montant
        number_format($cmd['percu'], 2, '.', ''),   // Formatage du perçu
        $cmd['date_livraison'],
        trim($cmd['description']), // Suppression des espaces inutiles
        $cmd['etat']
    ];
    echo implode($separator, $row) . "\r\n";
}

exit;
?>
