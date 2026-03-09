

<?php
require "backend/connexion.php";

// Récupération des commandes
$sql = $db->prepare("SELECT commandes.*, client.nom_client, client.num_client FROM commandes JOIN client ON commandes.client_id = client.id");
$sql->execute();
$dateActuelle = new DateTime();
$commandes = $sql->fetchAll(PDO::FETCH_ASSOC); 

// Validation d'une commande
if (isset($_GET['validerCmd'])) {     
    $id = intval($_GET['validerCmd']);  
    if ($id <= 0) {
        die("ID invalide");
    }
    $sql = $db->prepare("UPDATE commandes SET etat='Livrée', date_livraison=NOW() WHERE id=?");     
    $sql->execute([$id]);      
}

// Supprimer une commande
if (isset($_POST['deleteCmd'])) {
    $id = $_GET['deleteCmd'];
    if (!is_numeric($id)) {
        die("id invalide");
    }
    $stmt = $db->prepare("DELETE FROM commandes WHERE id= ?");
    $stmt->execute();
    // exit();
    // header("Location:viewAlCmd.php");
}

// Modifier une commande
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateCmd'])) {
    $id = $_POST['id'];
    if ($id > 0) {
        $modele = $_POST['modele'];
        $montant = $_POST['montant'];
        $date_livraison = $_POST['date_livraison'];
        $etat = $_POST['etat'];
        
        $stmt = $db->prepare("UPDATE commandes SET modele=?, montant=?,  date_livraison=?,  etat=? WHERE id=?");
        $stmt->execute([$modele, $montant, $date_livraison, $etat, $id]);
    }
}

// Récupérer les commandes dont la livraison est dans 2 jours
$commandesDans2Jours = array_filter($commandes, function($cmd) use ($dateActuelle) {
    $dateLivraison = new DateTime($cmd['date_livraison']);
    $diff = $dateActuelle->diff($dateLivraison);
    return ($cmd['etat'] != 'Terminée' && $diff->days == 2); // Notification si 2 jours avant livraison
});

$totalCommandes = count($commandes);
$commandesAttente = count(array_filter($commandes, fn($cmd) => $cmd['etat'] == 'En attente'));
$commandesTerminée = count(array_filter($commandes, fn($cmd) => $cmd['etat'] == 'Terminée'));

// Statistiques dynamiques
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

    /* Notification styles */
    .notification-icon {
        font-size: 1.5rem;
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #f44336;
        color: white;
        border-radius: 50%;
        padding: 15px;
        cursor: pointer;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .notification-badge {
        position: absolute;
        top: 0;
        right: 0;
        background-color: red;
        color: white;
        border-radius: 50%;
        padding: 3px 8px;
        font-size: 0.8rem;
    }

    /* Notification List */
    .notification-list {
        position: fixed;
        bottom: 70px;
        right: 20px;
        background: white;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        width: 300px;
        display: none;
    }
    .notification-list ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .notification-list li {
        background-color: #f9f9f9;
        padding: 10px;
        margin-bottom: 5px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .notification-list li:hover {
        background-color: #e9e9e9;
    }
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
                    <a href="./backend/export.php" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Exporter</a>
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
                <h3><?= $commandesTerminée ?></h3>
                <p>Commandes terminées</p>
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
                $joursRestants = $cmd['etat'] == 'Terminée' ? 0 : ($dateActuelle > $dateLivraison ? '<span class="text-danger">Passé</span>' : $diff->days . ' jours');
                ?>
                <tr>
                    <td><?= htmlspecialchars($cmd['nom_client']) ?></td>
                    <td><?= htmlspecialchars($cmd['modele']) ?></td>
                    <td><?= htmlspecialchars($cmd['montant']) ?>fcfa</td>
                    <td><?= htmlspecialchars($cmd['percu']) ?>fcfa</td>
                    <td><?= htmlspecialchars($cmd['date_livraison']) ?></td>
                    <td><span class="badge bg-<?= $cmd['etat'] == 'Terminée' ? 'success' : 'warning' ?>"><?= htmlspecialchars($cmd['etat']) ?></span></td>
                    <td class="fw-bold text-<?= $joursRestants < 0 ? 'danger' : 'success' ?>">
                        <?= $joursRestants ?> 
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModalCmd<?= $cmd['id'] ?>">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModalCmd<?= $cmd['id'] ?>">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a href="https://wa.me/<?= htmlspecialchars($cmd['num_client']) ?>?text=Votre%20commande%20chez%20Tailor%20Flow%20est%20prête%2C%20veuillez%20venir%20la%20récupérer." 
                           class="btn btn-success btn-sm" target="_blank">
                            <i class="fas fa-check"></i> Valider
                        </a>
                       
                        <a href="indx.php?page=viewAlCmd&deleteCmd=<?php echo $cmd['id']; ?>" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Notification Icon -->
<?php if (count($commandesDans2Jours) > 0): ?>
    <div class="notification-icon" id="notificationIcon">
        <span class="notification-badge"><?= count($commandesDans2Jours) ?></span>
        <i class="fas fa-bell"></i>
    </div>
<?php endif; ?>

<!-- Notification List -->
<div class="notification-list" id="notificationList">
    <ul>
        <?php foreach ($commandesDans2Jours as $cmd): ?>
            <li>
                Commande de <?= htmlspecialchars($cmd['nom_client']) ?> - Livraison dans 2 jours
                <br>
                <strong>Modèle:</strong> <?= htmlspecialchars($cmd['modele']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<script>
    const notificationIcon = document.getElementById('notificationIcon');
    const notificationList = document.getElementById('notificationList');

    // Afficher ou cacher la liste des notifications au clic sur l'icône
    if (notificationIcon) {
        notificationIcon.addEventListener('click', () => {
            if (notificationList.style.display === 'block') {
                notificationList.style.display = 'none';
            } else {
                notificationList.style.display = 'block';
            }
        });
    }
</script>

