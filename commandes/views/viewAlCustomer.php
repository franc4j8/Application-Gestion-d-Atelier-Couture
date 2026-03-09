<?php
try {
    include "backend/connexion.php";
    
    // Récupération des clients
    $sql = $db->prepare("SELECT * FROM `client`");
    $sql->execute();
    $client = $sql->fetchAll(PDO::FETCH_ASSOC);
    $totalClients = count($client);
    
    // Récupération des mesures clients
    $sql = $db->prepare("SELECT * FROM `mesure_client`");
    $sql->execute();
    $mesures = $sql->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage();
    exit();
}

// Mise à jour d'un client
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_clt'])) {
    $id = $_POST['id'];
    
    if ($id > 0) {
        $nom_client = $_POST['nom_client'];
        $num_client = $_POST['num_client'];
        $email_client = $_POST['email_client'];
        $adresse_physique = $_POST['adresse_physique'];
        $notes_special = $_POST['notes_special'];

        // Requête préparée pour la mise à jour d'un client
        $stmt = $db->prepare("UPDATE client SET nom_client = :nom, num_client = :num, email_client = :email, adresse_physique = :adresse, notes_special = :notes WHERE id = :id");
        $stmt->execute([
            ':nom' => $nom_client,
            ':num' => $num_client,
            ':email' => $email_client,
            ':adresse' => $adresse_physique,
            ':notes' => $notes_special,
            ':id' => $id
        ]);
    
    }
}
?>

<style>
    body { background: #f4f4f9; font-family: Arial, sans-serif; }
    .container { margin-top: 10px; }
    .header { background: linear-gradient(135deg, #007bff, #6610f2); color: white; padding: 15px; border-radius: 8px; text-align: center; }
    .card-stats { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); text-align: center; }
    .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
    .table th, .table td { text-align: center; }
    .btn-action { transition: 0.3s; }
    .btn-action:hover { transform: scale(1.1); }
</style>

<div class="header">
    <h1>Gestion des Clients</h1>
</div>
<br>
<div class="d-flex justify-content-between mb-3">
    <h4>Liste des Clients</h4>
    <div>
        <a href="indx.php?page=addCustomer" class="btn btn-primary btn-sm me-2"><i class="fas fa-plus"></i> Nouveau client</a>
        <a href="./backend/exportCustomer.php" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Exporter</a>
    </div>
</div>

<div class="row my-4">
    <div class="col-md-4">
        <div class="card-stats">
            <h3><?= $totalClients ?></h3>
            <p>Total des Clients</p>
        </div>
    </div>
</div>

<div class="table-responsive" id="orderTable">
    <?php if (count($client) > 0): ?>
        <table class="table table-striped">
            <thead class="table-dark" style="color: rgb(221, 172, 13);">
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Nom du client</th>
                    <th scope="col">Email du client</th>
                    <th scope="col">Numéro du client</th>
                    <th scope="col">Adresse physique</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($client as $clt): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($clt['id']); ?></td>
                        <td><?php echo htmlspecialchars($clt['nom_client']); ?></td>
                        <td><?php echo htmlspecialchars($clt['email_client']); ?></td>
                        <td><?php echo htmlspecialchars($clt['num_client']); ?></td>
                        <td><?php echo htmlspecialchars($clt['adresse_physique']); ?></td>
                        <td>
                            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#viewModalC<?= $clt['id'] ?>" onclick="viewClient(<?= $clt['id'] ?>)">
                                <i class="fas fa-info-circle" id="fa-action"></i> Voir
                            </button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModalC<?= $clt['id'] ?>" onclick="editClient(<?= $clt['id'] ?>)">
                                <i class="fas fa-edit" id="fa-action"></i> Modifier
                            </button>
                            <a href="indx.php?page=viewsMesures&id=<?php echo $clt['id']; ?>" type="button" class="btn btn-secondary">Voir les mesures</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun client pour le moment</p>
    <?php endif; ?>
</div>

<script>
  
    // Fonction pour afficher un client (pas de modification ici, juste une alerte pour voir l'ID)
    function viewClient(id) {
        Swal.fire({
            title: 'Informations du Client',
            text: 'ID du client: ' + id,
            icon: 'info',
            confirmButtonText: 'Fermer'
        });
    }

    // Fonction pour modifier un client
    function editClient(id) {
        Swal.fire({
            title: 'Modification du Client',
            text: 'Vous êtes en train de modifier le client ID: ' + id,
            icon: 'info',
            confirmButtonText: 'Oui'
        });
    }
</script>
