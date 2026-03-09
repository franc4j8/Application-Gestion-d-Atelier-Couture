<?php
require "backend/connexion.php";

// Affichage des rendez-vous
try {
    $sql = $db->prepare("SELECT * FROM `rendez_vous` ORDER BY `date_rendez-vous` DESC");
    $sql->execute();
    $rendez_vous = $sql->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if (isset($_GET['deleteRd'])) {
    $id =$_GET['deleteRd'];
    $db->query("DELETE FROM `rendez_vous` WHERE id = $id");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_rdv'])) {
    $id = $_POST['id'];
    if ($id > 0) { // Vérification que l'ID est valide
        $nom = $_POST['nom_client'];
        $email = $_POST['email_client'];
        $telephone =$_POST['numero_client'];
        $date_rdv =$_POST['date_rendez-vous'];
        
        $db->query("UPDATE rendez_vous SET nom_client='$nom', email_client='$email', numero_client='$telephone',
         `date_rendez-vous`='$date_rdv' WHERE id=$id");
    }
   
}
?>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- SweetAlert2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
      body { background: #f4f4f9; font-family: Arial, sans-serif; }
      .header {
          background: linear-gradient(135deg, #007bff, #6610f2);
          color: white;
          padding: 20px;
          border-radius: 8px;
          text-align: center;
      }
      .card {
          border: none;
          border-radius: 10px;
          box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
          margin-bottom: 20px;
      }
      .card-header {
          background-color: #ffc107;
          color: #333;
          font-weight: bold;
      }
      .btn-action {
          transition: 0.3s;
      }
      .btn-action:hover { transform: scale(1.05); }
  </style>

<div class="container my-4">
    <div class="header">
        <h1><i class="fas fa-calendar-check"></i> Mes Rendez-vous</h1>
        <p class="lead">Gérez vos rendez-vous en toute sérénité</p>
    </div>

    <div class="d-flex justify-content-between align-items-center my-3">
        <h4 class="mb-0">Liste des rendez-vous</h4>
        <a href="#"
           data-bs-toggle="modal" data-bs-target="#addModalRdv" 
           class="btn btn-primary btn-action">
            <i class="fas fa-folder-plus"></i> Prendre un rendez-vous
        </a>
    </div>

    <?php if(count($rendez_vous) > 0): ?>
        <div class="row">
            <?php foreach($rendez_vous as $rdv): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <?php echo htmlspecialchars($rdv['nom_client']); ?>
                        </div>
                        <div class="card-body">
                            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($rdv['email_client']); ?></p>
                            <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($rdv['numero_client']); ?></p>
                            <p><i class="fas fa-calendar-alt"></i> <?php echo htmlspecialchars($rdv['date_rendez-vous']); ?></p>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <button class="btn btn-info btn-action" data-bs-toggle="modal" data-bs-target="#viewModalR<?= $rdv['id'] ?>">
                                <i class="fas fa-info-circle"></i> Voir
                            </button>
                            <button class="btn btn-warning btn-action" data-bs-toggle="modal" data-bs-target="#editModalR<?= $rdv['id'] ?>">
                                <i class="fas fa-edit"></i> Modifier
                            </button>
                            <a class="btn btn-danger btn-action delete-btn" href=" indx.php?page=viewAlRendez_vous&deleteRd=<?php echo $rdv['id'] ?>">
                                <i class="fas fa-trash-alt"></i> Supprimer
                            </a>
                           
                        </div>
                    </div>
                </div>

                
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> Vous n'avez pas de rendez-vous !
        </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="<?= $_SERVER['HTTP_REFERER'] ?? 'home.php' ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>



<!-- Bootstrap Bundle avec Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


