

<?php
require "backend/connexion.php";

    // Récupération des commandes

        $sql = $db->prepare("SELECT *
                            FROM commandes 
                            JOIN client ON commandes.client_id = client.id");
        $sql->execute();
        $dateActuelle = new DateTime();
        $commandes = $sql->fetchAll(PDO::FETCH_ASSOC);
     
        // if(isset($_POST['deleteCmd'])) {     
        //     $id = intval($_POST['deleteCmd']); // Sécurisation de l'ID
        //     if($id <= 0){         
        //         die("ID invalide");     
        //     }    
        
            
        //     $stmt = $db->prepare("DELETE FROM commandes WHERE id= ?");
        //     $stmt->execute([$id]);
        //     if (!$stmt->execute([$id])) {
        //         print_r($stmt->errorInfo()); // Affiche l'erreur SQL
        //         exit;
        //     }
            
        // }
        if (isset($_POST['deleteCmd'])) {     
            $id = $_POST['deleteCmd'];
            
            // Vérifie si l'ID est valide
            if (!is_numeric($id)) {         
                die("ID invalide");     
            }
        
            // Préparer la requête de suppression
            $stmt = $db->prepare("DELETE FROM commandes WHERE id = ?");
            
            // Exécuter la requête de suppression
            if ($stmt->execute([$id])) {
                // Redirection après suppression
                header("Location: indx.php?page=viewAlCmd");
                exit();  // Toujours ajouter un exit() après header() pour éviter d'exécuter du code après
            } else {
                // Afficher l'erreur SQL pour aider au débogage (mais après la redirection)
                $errorInfo = $stmt->errorInfo();
                die("Erreur SQL : " . implode(", ", $errorInfo)); // Afficher l'erreur SQL si nécessaire
            }
        }
        
        
        
        
           
        
// Valider une commande  
if (isset($_GET['validerCmd'])) {     
    $id = intval($_GET['validerCmd']);  
    if ($id <= 0) {
        die("ID invalide");
    }
    $sql = $db->prepare("UPDATE commandes SET etat='Livrée', date_livraison=NOW() WHERE id=?");     
    $sql->execute([$id]);     
    header("Location: indx.php?page=viewAlCmd");
    exit;  
}  
//  // Supprimer une commande
//  if(isset($_POST['deleteCmd'])){
//     $id = $_GET['deleteCmd'];
//     if(!is_numeric($id)){
//         die("id invalid");
//     }
//     $stmt = $db->prepare("DELETE FROM commandes WHERE id= ?");
//     $stmt->execute();
//     exit();
//     header("Location:viewAlCmd.php");

// }


// Valider une commande
// if (isset($_GET['validerCmd'])) {
//     require "backend/connexion.php";
//     $id = $_GET['validerCmd'];
//     $sql = $db->prepare("UPDATE commandes SET etat='Livrée', date_livraison=NOW() WHERE id=?");
//     $sql->execute([$id]);
//     header("Location:indx.php?page=viewAlCmd.php");
//     exit();
// }


   


// Modifier une commande
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cmd'])) {
    $id = $_POST['id'];
    if ($id > 0) {
        $modele = $_POST['modele'];
        $montant = $_POST['montant'];
        $percu = $_POST['percu'];
        $date_livraison = $_POST['date_livraison'];
        $description = $_POST['description'];
        $etat = $_POST['etat'];
        
        $stmt = $db->prepare("UPDATE commandes SET modele=?, montant=?, percu=?, date_livraison=?, description=?, etat=? WHERE id=?");
        $stmt->execute([$modele, $montant, $percu, $date_livraison, $description, $etat, $id]);
    }
    header("Location: indx.php?page=viewAlCmd");
    exit;
}

// Statistiques dynamiques
$totalCommandes = count($commandes);
$commandesAttente = count(array_filter($commandes, fn($cmd) => $cmd['etat'] == 'En attente'));
$commandesLivrees = count(array_filter($commandes, fn($cmd) => $cmd['etat'] == 'Livrée'));
?>

<style>
        body { background: #f4f4f9; font-family: Arial, sans-serif; }
        .container { margin-top: 30px; }
        .header { background: linear-gradient(135deg, #007bff, #6610f2); color: white; padding: 15px; border-radius: 8px; text-align: center; }
        .card-stats { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); text-align: center; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .table th, .table td { text-align: center; }
        .btn-action { transition: 0.3s; }
        .btn-action:hover { transform: scale(1.1); }
       

    </style>

<div class="container">
  <div class="header">
     <h1>Gestion des Commandes</h1>
   </div>
<br>
   <div class="d-flex justify-content-between mb-3">
                <h4>Liste des commandes</h4>
                <div>
                    <a href="indx.php?page=addCmd" class="btn btn-primary btn-sm me-2"><i class="fas fa-plus"></i> Nouvelle Commande</a>
                    <a href="export.php" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Exporter</a>
                </div>
            </div>
    <div class="row my-4">
        <div class="col-md-4">
            <div class="card-stats">
                <h3><?= $totalCommandes ?></h3>
                <p>Total des commandes</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stats">
                <h3><?= $commandesAttente ?></h3>
                <p>Commandes en attente</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stats">
                <h3><?= $commandesLivrees ?></h3>
                <p>Commandes livrées</p>
            </div>
        </div>
    </div>

    <table class="table table-striped table-bordered table-responsive" id="orderTable" >
        <thead class="table-dark">
            <tr>
                <th>Nom Client</th>
                <th>Modèle</th>
                <th>Montant</th>
                <th>Perçu</th>
                <th>Date Livraison</th>
                <th>État</th>
                <th>Jours Restants</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($commandes as $cmd): ?>
                <?php
                $dateLivraison = new DateTime($cmd['date_livraison']);
                $diff = $dateActuelle->diff($dateLivraison);
                $joursRestants = $cmd['etat'] == 'Livrée' ? 0 : ($dateActuelle > $dateLivraison ? -$diff->days : $diff->days);
                ?>
                <tr>
                    <td><?= htmlspecialchars($cmd['nom_client']) ?></td>
                    <td><?= htmlspecialchars($cmd['modele']) ?></td>
                    <td><?= htmlspecialchars($cmd['montant']) ?>fcfa</td>
                    <td><?= htmlspecialchars($cmd['percu']) ?>fcfa</td>
                    <td><?= htmlspecialchars($cmd['date_livraison']) ?></td>
                    <td><span class="badge bg-<?= $cmd['etat'] == 'Livrée' ? 'success' : 'warning' ?>"><?= htmlspecialchars($cmd['etat']) ?></span></td>
                    <td class="fw-bold text-<?= $joursRestants < 0 ? 'danger' : 'success' ?>">
                        <?= $joursRestants ?> jours
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModalCmd<?= $cmd['id'] ?>">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModalCmd<?= $cmd['id'] ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        <!-- <a href="indx.php?page=viewAlCmd&validerCmd=<?= $cmd['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Valider cette commande ?');">
                            <i class="fas fa-check"></i> Valider
                        </a> -->
                        <a href="javascript:void(0)" class="btn btn-success btn-sm validate-btn" data-client-num="<?= htmlspecialchars($cmd['num_client']) ?>" onclick="sendWhatsAppMessage(<?= htmlspecialchars($cmd['num_client']) ?>)">
                            <i class="fas fa-check"></i> Valider
                        </a>


                        <a href="indx.php?page=viewAlCmd&deleteCmd=<?= $cmd['id'] ?>" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                       
                        
                       

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<!-- <script>
    function sendWhatsAppMessage(clientNum) {
    // Message à envoyer
    const message = "Votre commande dans l'atelier Tyler Flo est terminée, veuillez passer et récupérer.";
    
    // URL de l'API WhatsApp
    const url = https://wa.me/${clientNum}?text=${encodeURIComponent(message)};
    
    // Ouvre un nouvel onglet ou une nouvelle fenêtre avec le lien WhatsApp
    window.open(url, '_blank');
}

</script> -->