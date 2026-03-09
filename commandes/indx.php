<?php 
require "./backend/connexion.php";

if(isset($_POST['addRendez_vous'])){
    //recuperation des informations
  $nom_client = $_POST['nom_client'];
  $email_client = $_POST['email_client'];
  $numero_client = $_POST['numero_client'];
  $date_rendez_vous = $_POST['date_rendez-vous'];
  if(!empty($nom_client)&& !empty($numero_client)&& !empty($date_rendez_vous)){
    $req = $db->prepare("INSERT INTO `rendez_vous` (`nom_client`, `email_client`, `numero_client`, `date_rendez-vous`)
    VALUES(?,?,?,?)");
    $req->execute([$nom_client, $email_client, $numero_client, $date_rendez_vous]);
    // exit();
  }
}

$sql = $db->prepare("SELECT * FROM `client`");
    $sql->execute();
    if ($sql->execute()) {
        $client = $sql->fetchAll(PDO::FETCH_ASSOC);
    } else {
        throw new Exception("Erreur de récupération");
    }

    try{   
      $sql=$db->prepare(" SELECT * FROM `rendez_vous`");
       $sql->execute();
      if($sql->execute()){
       $rendez_vous = $sql->fetchAll(PDO::FETCH_ASSOC);
     }else{
       throw new Exception(" erreur de recuperation");
     }
  }catch(PDOException $e)  
     { echo "error". $e->getMessage();
        exit();
    } 
    try{   
      $sql=$db->prepare(" SELECT * FROM `mesure_client`");
       $sql->execute();
      if($sql->execute()){
       $mesures = $sql->fetchAll(PDO::FETCH_ASSOC);
     }else{
       throw new Exception(" erreur de recuperation");
     }
  }catch(PDOException $e)  
     { echo "error". $e->getMessage();
        exit();
    } 

    try{ 
      $sql = $db->prepare("SELECT *
      FROM commandes 
      JOIN client ON commandes.client_id = client.id");
      $sql->execute();
      $dateActuelle = new DateTime();
      $commandes = $sql->fetchAll(PDO::FETCH_ASSOC);
    }catch(PDOException $e)  
    { echo "error". $e->getMessage();
      exit();
    } 

    // Récupération des accessoires
try {
  $sql = $db->prepare("SELECT * FROM accessoire");
  $sql->execute();
  $fournitures = $sql->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  echo "<script>Swal.fire('Erreur', 'Erreur de récupération des fournitures: " . $e->getMessage() . "', 'error');</script>";
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css" />
        <link
          rel="stylesheet"
          href="../font_awesome/node_modules/@fortawesome/fontawesome-free/css/all.min.css"
        />
        <link rel="stylesheet" href="../datatable/datatables.min.css" />
        <link href="../datatable/datatables.css" rel="stylesheet"></link>
        <link

          rel="stylesheet"
          href="../sweetalert2/node_modules/sweetalert2/dist/sweetalert2.css"
        />
        <link rel="stylesheet" href="style.css" />
        <!-- lorsque je suis en ligne-->
        <link
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
          crossorigin="anonymous"
        />
        <link href="DataTables/datatables.min.css" rel="stylesheet" />
        <script src="DataTables/datatables.min.js"></script>
        <link rel="stylesheet" type="text/css" href="dist/sweetalert.css" />
        <link rel="stylesheet" href="css/dashboard.css" />
        <link rel="stylesheet" href="style.css" />
        <title>Tailor managment</title>
    <link href="../datatable/datatables.css" rel="stylesheet"></link>
  <style>
    .mydash{
      background-color: #2C2C38;
    
      /* background: linear-gradient(to right, #2A3D66, #D4AF37); */
    }
    .logo{
      margin-left: 15px;
      margin-top: 5px;
      font-size: 22px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 2px;
    }
    .logoA{
      margin-left: 15px;
      margin-top: 5px;
      font-size: 40px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 2px;
    }
    .logo-primary{ color: #2A3D66;}
    .logo-secondary{
      color: #D4AF37;
      position: relative;
    }
    .logo-secondary::after{
      content: '';
      position: absolute;
      left: 0;
      bottom: -5px;
      width: 100%;
      height: 3px;
      color: #D4AF37;
      box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);

    }
    .accueil{
      background-color: #ffffff;
        color: #333;
      /*background: linear-gradient(135deg,rgb(13, 10, 10),rgb(37, 42, 67));*/
      background-size:cover;
      opacity: 0.8;
      font-size: 12px;
      color:rgba(31, 29, 29, 0.65);
      margin-left: 17%;
      }
      .icon-dash{color: #2A3D66;}
      .icon-all-cmd{color: #28A745;}
      .icon-notyf{color: #D4Af37;}
      .icon-stock{color: #8B5A2B;}
      .icon-accessoire{color: #FFC107;}
      .icon-rendez-vous{color: #007Bff;}
      .icon-cmd{color:#28A745;}
      #nav-link{
        color: #2A3D66;
        font-size: 10px;
        font-weight: bold;
        text-transform: uppercase;
        border-radius:5px;
        width: 80%;
        border:0.1px solid rgb(23, 4, 4);
        margin-left: 12px;


      }
    #nav-link:hover{
      border:2px solid rgb(92, 37, 221);
      background-color:rgba(235, 222, 222, 0.5);
    }
    #nav-linkd{
      border solid rgb(108, 109, 107);
      background-color:rgba(128, 128, 128, 0.5) ;
      width: 80%;
      height: 50px;
      margin-left: 15px;
      color: rgb(43, 13, 213);
      font-size: 14px;
    }
  </style>
</head>
<body>
<div class="row">
      <div class="col-4 mydash">
        <div class="container-fluid">
          <div class="row">
            <nav
              class="col-md-2 d-none d-md-block  border border-rounded sidebar"
            >
              <div class="sidebar-sticky">
                <div class="logo"><span class="logo-primary"><i>T</i>ailor</span><span class="logo-secondary"><i>F</i>low</span></div>
                <br>
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a class="nav-link  btn shadow-lg  px-1 " id="nav-link" href="indx.php?page=home">
                      <i class="fas fa-home fa-2x icon-dash" ></i><br>
                      Accueil 
                    </a>
                  </li>
                  <br>
                <ul class="nav flex-column ">
                  <li class="nav-item">
                    <a class="nav-link btn shadow-lg px-1 " id="nav-link" href="indx.php?page=dash">
                      <i class="fas fa-tachometer-alt fa-2x icon-dash" ></i><br>
                      Dashboard 
                    </a>
                  </li>
                  <br>
                  <li
                    class="nav-item"
                    
                  >
                    <a class="nav-link  btn shadow-lg px-1 " id="nav-link"  href="indx.php?page=viewAlCustomer">
                      <i class="fas fa-users fa-2x icon-rendez-vous"></i><br>
                      Liste des client
                    </a>
                  </li>
                  <br>
                  <li
                    class="nav-item"
                  >
                    <a class="nav-link  btn shadow-lg  px-1 " id="nav-link"  href="indx.php?page=viewAlRendez_vous">
                      <i class="fas fa-calendar-alt fa-2x icon-rendez-vous"></i><br>
                      Mes rendez-vous
                    </a>
                  </li>
                  <br>
                  <li
                    class="nav-item"
                  >
                    <a class="nav-link  btn shadow-lg  px-1 " id="nav-link" href="indx.php?page=viewAlFourniture">
                      <i class="fas fa-gift fa-2x icon-accessoire"></i><br>
                      Liste des accessoire
                    </a>
                  </li>
                  <br>
                  <li class="nav-item">
                    <a class="nav-link  btn shadow-lg  px-1 " id="nav-link" href="indx.php?page=viewAlCmd">
                      <i class="fas fa-list-alt fa-2x icon-all-cmd"></i><br>
                       Voir les commandes
                    </a>
                  </li>
                  <br>
                  <li
                    class="nav-item"
                    data-bs-toggle="modal"
                    data-bs-target="#addModalNotification"
                  >
                    <a class="nav-link  btn shadow-lg  px-1 " id="nav-link" href="indx.php?page=notif">
                      <i class="fa fa-bell  fa-2x icon-notyf"></i><br>
                      Notifications
                    </a>
                  </li>
                    <br>
                    <br>
                  <li class="nav-item">
                  <a href="index.php" class="nav-link btn shawdow-lg"id="nav-linkd" >
                  <i class="fas fa-sign-out" ></i>
                   Deconnexion 
                  </a>
                  </li>
                </ul>
              </div>
            </nav>
          </div>
        </div>
      </div>
    
      <div class="accueil  col-8 offset-2 border" style="width: 82%;" >
        <div class="mx-5 content" style="height: 100vh"; >
            <?php include "router.php"; ?>

        </div>
      
    </div>
 </div>   

 
 <?php  foreach($rendez_vous as $rdv): ?>
  <!-- Modal Vue détail -->
  <div class="modal fade in" id="viewModalR<?= $rdv['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel<?= $rdv['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel<?= $rdv['id'] ?>">Détail du Rendez-vous</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                      </div>
                      <div class="modal-body">
                        <p><strong>Nom :</strong> <?php echo htmlspecialchars($rdv['nom_client']); ?></p>
                        <p><strong>Email :</strong> <?php echo htmlspecialchars($rdv['email_client']); ?></p>
                        <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($rdv['numero_client']); ?></p>
                        <p><strong>Date :</strong> <?php echo htmlspecialchars($rdv['date_rendez-vous']); ?></p>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Modal Édition -->
                <div class="modal fade in" id="editModalR<?= $rdv['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $rdv['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <form action="indx.php?page=viewAlRendez_vous" method="POST">
                        <div class="modal-header">
                          <h5 class="modal-title" id="editModalLabel<?= $rdv['id'] ?>">Modifier le Rendez-vous</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id" value="<?= $rdv['id'] ?>">
                          <div class="mb-3">
                              <label class="form-label"><i class="fas fa-user"></i> Nom du client</label>
                              <input type="text" class="form-control" name="nom_client" value="<?= htmlspecialchars($rdv['nom_client']); ?>" required>
                          </div>
                          <div class="mb-3">
                              <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                              <input type="email" class="form-control" name="email_client" value="<?= htmlspecialchars($rdv['email_client']); ?>" required>
                          </div>
                          <div class="mb-3">
                              <label class="form-label"><i class="fas fa-phone"></i> Téléphone</label>
                              <input type="text" class="form-control" name="numero_client" value="<?= htmlspecialchars($rdv['numero_client']); ?>" required>
                          </div>
                          <div class="mb-3">
                              <label class="form-label"><i class="fas fa-calendar-alt"></i> Date du rendez-vous</label>
                              <input type="datetime-local" class="form-control" name="date_rendez-vous" value="<?= date('Y-m-d\TH:i', strtotime($rdv['date_rendez-vous'])); ?>" required>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                          <button type="submit" name="update_rdv" class="btn btn-success">Enregistrer</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
<?php endforeach; ?>

<!-- Modal pour ajouter un rendez-vous  -->
<div class="modal fade in" id="addModalRdv" tabindex="-1" aria-labelledby="addModalLabelRdv" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabelRdv">Prendre un Rendez-vous</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <!-- Champs pour l'ajout -->
          <div class="mb-3">
              <label class="form-label">Nom du client</label>
              <input type="text" class="form-control" name="nom_client" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email_client" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Téléphone</label>
              <input type="text" class="form-control" name="numero_client" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Date du rendez-vous</label>
              <input type="date" class="form-control" name="date_rendez-vous" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" name="addRendez_vous">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

    <?php foreach ($mesures as $ms): ?>
    <div class="modal fade in" id="viewModalM<?= $ms['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Détails du Client: <?= $clt['nom_client'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Contenu du modal Voir -->
                    <p><strong>Cou:</strong> <?= htmlspecialchars($ms['tour_de_cou']) ?></p>
                   
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                   
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Modals pour voir et éditer les clients -->
<?php foreach ($client as $clt): ?>
    <!-- Modal Voir -->
    <div class="modal fade in" id="viewModalC<?= $clt['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Détails du Client: <?= $clt['nom_client'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Contenu du modal Voir -->
                    <p><strong>Email:</strong> <?= htmlspecialchars($clt['email_client']) ?></p>
                    <p><strong>Numéro:</strong> <?= htmlspecialchars($clt['num_client']) ?></p>
                    <p><strong>Adresse:</strong> <?= htmlspecialchars($clt['adresse_physique']) ?></p>
                    <p><strong>Notes:</strong> <?= htmlspecialchars($clt['notes_special']) ?></p>
                  
                   
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Modifier -->
     <div class="modal fade in" id="editModalC<?= $clt['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true"> 
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Modifier le Client: <?= $clt['nom_client'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST">
                        <input type="hidden" name="id" value="<?= $clt['id'] ?>" />
                        <div class="mb-3">
                            <label for="nom_client" class="form-label">Nom du client</label>
                            <input type="text" class="form-control" name="nom_client" value="<?= $clt['nom_client'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="num_client" class="form-label">Numéro du client</label>
                            <input type="text" class="form-control" name="num_client" value="<?= $clt['num_client'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="email_client" class="form-label">Email du client</label>
                            <input type="email" class="form-control" name="email_client" value="<?= $clt['email_client'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="adresse_physique" class="form-label">Adresse Physique</label>
                            <input type="text" class="form-control" name="adresse_physique" value="<?= $clt['adresse_physique'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="notes_special" class="form-label">Notes spéciales</label>
                            <textarea class="form-control" name="notes_special" required><?= $clt['notes_special'] ?></textarea>
                        </div>
                        <button type="submit" name="update_clt" class="btn btn-primary">Mettre à jour</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- //accessoires -->
<?php foreach ($fournitures as $fnt): ?>
  <div class="modal fade in" id="viewModalF<?= $fnt['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Détails sur l'article: <?= $fnt['nom_article'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Contenu du modal Voir -->
                    <p><strong>Quantite:</strong> <?= htmlspecialchars($fnt['qte']) ?></p>
                    <p><strong>Fournisseur:</strong> <?= htmlspecialchars($fnt['founisseur']) ?></p>
                    <p><strong>Email Fournisseur:</strong> <?= htmlspecialchars($fnt['email_four']) ?></p>
                    <p><strong>Numéro Founissur:</strong> <?= htmlspecialchars($fnt['tel_fourn']) ?></p>
                    <p><strong>Montant:</strong> <?= htmlspecialchars($fnt['montant']) ?></p>
                 </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- editer -->

    
<div class="modal fade in" id="editModalF<?= $fnt['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true"> 
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Modifier l'accssoire</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST">
                        <input type="hidden" name="id" value="<?= $fnt['id'] ?>" />
                        <div class="mb-3">
                            <label for="nom_article" class="form-label">Nom </label>
                            <input type="text" class="form-control" name="nom_article" value="<?= $fnt['nom_article'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="founisseur" class="form-label">Fournisseur </label>
                            <input type="text" class="form-control" name="founisseur" value="<?= $fnt['founisseur'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="qte" class="form-label">Quantité</label>
                            <input type="number" class="form-control" name="qte" value="<?= $fnt['qte'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="email_four" class="form-label">Email du founisseur</label>
                            <input type="email" class="form-control" name="email_four" value="<?= $fnt['email_four'] ?>" required />
                        </div>
                        <div class="mb-3">
                            <label for="tel_fourn" class="form-label">Téléphone du founisseur</label>
                            <input type="text" class="form-control" name="tel_fourn" value="<?= $fnt['tel_fourn'] ?>" required />
                        </div>
                       
                        <button type="submit" name="update_fnt" class="btn btn-primary">Mettre à jour</button>
                   
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
                </form>
                </div> 
            </div>
        </div>
    </div>
  <?php endforeach; ?>
<?php foreach($commandes as $cmd): ?>
   <!-- Modal pour voir -->
          <div class="modal fade in" id="viewModalCmd<?= $cmd['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="viewModalLabel">Détails de la commande</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Nom Client:</strong> <?= htmlspecialchars($cmd['nom_client']) ?></p>
                                    <p><strong>Modèle:</strong> <?= htmlspecialchars($cmd['modele']) ?></p>
                                    <p><strong>Montant:</strong> <?= htmlspecialchars($cmd['montant']) ?> fcfa</p>
                                    <p><strong>Perçu:</strong> <?= htmlspecialchars($cmd['percu']) ?> fcfa</p>
                                    <p><strong>Date Livraison:</strong> <?= htmlspecialchars($cmd['date_livraison']) ?></p>
                                    <p><strong>État:</strong> <?= htmlspecialchars($cmd['etat']) ?></p>
                                    <p><strong>Jours Restants:</strong> <?= $joursRestants ?> jours</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal pour modifier -->
                    <div class="modal fade in" id="editModalCmd<?= $cmd['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Modifier la commande</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="" method="POST">
                                        <!-- Champs de formulaire pour modifier la commande -->
                                        <input type="hidden" name="id" value="<?= $cmd['id'] ?>">
                                        <div class="mb-3">
                                            <label for="modele" class="form-label">Modèle</label>
                                            <input type="text" class="form-control" id="modele" name="modele" value="<?= htmlspecialchars($cmd['modele']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="montant" class="form-label">Montant</label>
                                            <input type="number" class="form-control" id="montant" name="montant" value="<?= htmlspecialchars($cmd['montant']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="etat" class="form-label">Etat</label>
                                            <select id="etat" name="etat" class="form-select" required>
                                            <option hidden><?= htmlspecialchars($cmd['etat']) ?></option>
                                            <option value="Non commencé">Non commencé</option>
                                            <option value="En cours">En cours de préparation</option>
                                            <option value="En attente">En attente de réalisation</option>
                                            <option value="Terminée">Terminée</option>
                                            
                                        </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="date_livraison" class="form-label">Date livaison</label>
                                            <input type="date" class="form-control" id="date_livraison" name="date_livraison" value="<?= htmlspecialchars($cmd['date_livraison']) ?>" required>
                                        </div>
                                        <button type="submit"  name="updateCmd"class="btn btn-primary">Modifier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade in" id="viewModalCmdW<?= $cmd['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="viewModalLabel">Laisser un message</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  <form action="" method="post">
                                  <p><strong>Chère Client(e):</strong>  <input class="form-control" type="text" value="<?= htmlspecialchars($cmd['nom_client']) ?>" name="nom_client" id="nom_client"></p>
                                    <p><strong>Modèle:</strong>  <input class="form-control" type="text" value="<?= htmlspecialchars($cmd['modele']) ?>" name="modele" id="modele"></p>
                                    <p><strong>Montant:</strong>  <input class="form-control" type="text" value="<?= htmlspecialchars($cmd['montant']) ?>" name="montant" id="montant"></p>
                                    <p><strong>Deposer:</strong>  <input class="form-control" type="text" value="<?= htmlspecialchars($cmd['percu']) ?>" name="percu" id="percu"></p>
                                    <?php $reste = $cmd['montant'] -$cmd['percu']?>
                                    <p><strong>Reste:</strong>  <input class="form-control" type="text" value="<?= htmlspecialchars($reste) ?>" name="reste" id="reste"></p>
                                    <p><strong>État:</strong> <input class="form-control" type="text" value="<?= htmlspecialchars($cmd['etat']) ?>" name="etat" id="etat"></p>
                                    <P><strong>Message:</strong><input type="text" class="form-control"value="votre commande est terminée" name="msg" id="msg"></P>
                                  </form>
                                </div>
                                <div class="modal-footer">
                                  <input type="submit" value="WhatsApp" onclick="EnvoyerWhatsapp();">                                
                                </div>
                            </div>
                        </div>
                    </div>
  <?php endforeach; ?>
 
 <!-- en local -->


    <script src="../jquery/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="../jquery/node_modules/jquery/dist/jquery.js"></script>
    <script src="../bootstrap/bootstrap.bundle.min.js"></script>
   
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../sweetalert2/node_modules/sweetalert2/dist/sweetalert2.all.js"></script>
    <script src="../datatable/datatables.min.js"></script>

    <!-- lorsque je suis en ligne-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
    <script src="DataTables/datatables.min.js"></script>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
      integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
      integrity="sha512-JobWAqYk5CSjWuVV3mxgS+MmccJqkrBaDhk8SKS1BW+71dJ9gzascwzW85UwGhxiSyR7Pxhu50k+Nl3+o5I49A=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>
    <script src="https://cdn.jsdelir.net/npm/sweetalert2@11"></script>
    <script src="dist/sweetalert.min.js"></script>
    <script src="procces.js"></script>
    <!-- <script>
      let a = 0;
      if(a == 0){
        Swal.fire({
        title:'Succes',
        text:'commande enregistrer avec success',
        icon:'success',
      }); 
   
      }
      </script>  -->
  </body>
</html>

  <!-- Lien vers Bootstrap JS et Popper -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gyb2h3KnmV0l0D5pD26pGmYxCSdMmY2tNAdA12eDvoIloG2w5p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0Kzq9pB5zbsB2Q9b8rZOpIRk5dy4bUwpcpXjOQp9mBjpVYdD" crossorigin="anonymous"></script>
