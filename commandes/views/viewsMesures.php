<?php
// Connexion à la base de données
include "backend/connexion.php";

// Vérifier que l'ID du client est passé dans l'URL et récupérer ses mesures
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_client = (int)$_GET['id'];
    if ($id_client <= 0) {
        die("ID de client invalide");
    }
    // Récupérer les mesures et le nom du client
    $sql = $db->prepare("SELECT * FROM mesure_client JOIN client ON mesure_client.id_client = client.id WHERE client.id = ?");
    $sql->execute([$id_client]);
    $mesures = $sql->fetch(PDO::FETCH_ASSOC);
    if (!$mesures) {
        die("Aucune mesure trouvée pour ce client");
    }
} else {
    die("Client non spécifié");
}

// Traitement du formulaire lors de la soumission
if (isset($_POST["updateM"])) {
    $id_client = $_POST['id_client'];
    $tour_de_cou              = $_POST['tour_de_cou'];
    $carrure                  = $_POST['carrure'];
    $tour_de_poitrine         = $_POST['tour_de_poitrine'];
    $hauteur_poitrine         = $_POST['hauteur_poitrine'];
    $tour_de_dessous_poitrine = $_POST['tour_de_dessous_poitrine'];
    $longueur_entrejambe      = $_POST['longueur_entrejambe'];
    $largeur_de_dos           = $_POST['largeur_de_dos'];
    $longueur_de_dos          = $_POST['longueur_de_dos'];
    $longueur_de_buste        = $_POST['longueur_de_buste'];
    $tour_de_bras             = $_POST['tour_de_bras'];
    $manche                   = $_POST['manche'];
    $tour_de_poignet          = $_POST['tour_de_poignet'];
    $tour_de_taille           = $_POST['tour_de_taille'];
    $hauteur_de_taille        = $_POST['hauteur_de_taille'];
    $tour_de_bassin           = $_POST['tour_de_bassin'];
    $hauteur_de_bassin        = $_POST['hauteur_de_bassin'];
    $tour_cuisse              = $_POST['tour_cuisse'];
    $tour_genou               = $_POST['tour_genou'];
    $tour_mollet              = $_POST['tour_mollet'];
    $tour_cheville            = $_POST['tour_cheville'];
    $longueur_total           = $_POST['longueur_total'];

    // Requête de mise à jour
    $update = $db->prepare("UPDATE mesure_client SET 
        tour_de_cou = ?, carrure = ?, tour_de_poitrine = ?, hauteur_poitrine = ?,
        tour_de_dessous_poitrine = ?, longueur_entrejambe = ?, largeur_de_dos = ?, longueur_de_dos = ?,
        longueur_de_buste = ?, tour_de_bras = ?, manche = ?, tour_de_poignet = ?,
        tour_de_taille = ?, hauteur_de_taille = ?, tour_de_bassin = ?, hauteur_de_bassin = ?,
        tour_cuisse = ?, tour_genou = ?, tour_mollet = ?, tour_cheville = ?, longueur_total = ?
        WHERE id_client = ?");
        
    $result = $update->execute([
        $tour_de_cou, $carrure, $tour_de_poitrine, $hauteur_poitrine,
        $tour_de_dessous_poitrine, $longueur_entrejambe, $largeur_de_dos, $longueur_de_dos,
        $longueur_de_buste, $tour_de_bras, $manche, $tour_de_poignet,
        $tour_de_taille, $hauteur_de_taille, $tour_de_bassin, $hauteur_de_bassin,
        $tour_cuisse, $tour_genou, $tour_mollet, $tour_cheville, $longueur_total,
        $id_client
    ]);

    if ($result) {
        
    } else {
        die("Erreur lors de la mise à jour des mesures.");
    }
}
?>


  <style>
      
      .container {
          background-color: white;
          padding: 30px;
          border-radius: 15px;
          box-shadow: 0 4px 8px rgba(0,0,0,0.1);
          margin-top: 50px;
      }
      h2 {
          color: #28a745;
          text-align: center;
          margin-bottom: 20px;
      }
      .form-label {
          font-weight: bold;
          color: #333;
      }
      .btn-custom {
          background-color: #28a745;
          color: white;
          border: none;
          padding: 10px 20px;
          border-radius: 10px;
          font-size: 16px;
          margin-right: 10px;
      }
      .btn-custom:hover {
          background-color: #218838;
      }
      .btn-update {
          background-color: #007bff;
          color: white;
          border: none;
          padding: 10px 20px;
          border-radius: 10px;
          font-size: 16px;
      }
      .btn-update:hover {
          background-color: #0069d9;
      }
  </style>
</head>
<body>
<div class="container">
    <h2>Mise à jour des Mesures de <?php echo htmlspecialchars($mesures['nom_client']); ?></h2>
    <form action="" method="POST">
        <!-- Champ caché pour l'ID du client -->
        <input type="hidden" name="id_client" value="<?php echo $id_client; ?>">
        
        <div class="row g-3">
            <div class="col-md-3">
                <label for="tour_de_cou" class="form-label">Tour de cou</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_cou" id="tour_de_cou" value="<?php echo htmlspecialchars($mesures['tour_de_cou']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="carrure" class="form-label">Carrure</label>
                <input type="number" step="0.01" class="form-control" name="carrure" id="carrure" value="<?php echo htmlspecialchars($mesures['carrure']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="tour_de_poitrine" class="form-label">Tour de poitrine</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_poitrine" id="tour_de_poitrine" value="<?php echo htmlspecialchars($mesures['tour_de_poitrine']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="hauteur_poitrine" class="form-label">Hauteur poitrine</label>
                <input type="number" step="0.01" class="form-control" name="hauteur_poitrine" id="hauteur_poitrine" value="<?php echo htmlspecialchars($mesures['hauteur_poitrine']); ?>" required />
            </div>
        </div>

        <!-- Autres mesures -->
        <div class="row g-3 mt-3">
            <div class="col-md-3">
                <label for="tour_de_dessous_poitrine" class="form-label">Tour de dessous poitrine</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_dessous_poitrine" id="tour_de_dessous_poitrine" value="<?php echo htmlspecialchars($mesures['tour_de_dessous_poitrine']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="longueur_entrejambe" class="form-label">Longueur entrejambe</label>
                <input type="number" step="0.01" class="form-control" name="longueur_entrejambe" id="longueur_entrejambe" value="<?php echo htmlspecialchars($mesures['longueur_entrejambe']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="largeur_de_dos" class="form-label">Largeur de dos</label>
                <input type="number" step="0.01" class="form-control" name="largeur_de_dos" id="largeur_de_dos" value="<?php echo htmlspecialchars($mesures['largeur_de_dos']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="longueur_de_dos" class="form-label">Longueur de dos</label>
                <input type="number" step="0.01" class="form-control" name="longueur_de_dos" id="longueur_de_dos" value="<?php echo htmlspecialchars($mesures['longueur_de_dos']); ?>" required />
            </div>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-md-3">
                <label for="longueur_de_buste" class="form-label">Longueur de buste</label>
                <input type="number" step="0.01" class="form-control" name="longueur_de_buste" id="longueur_de_buste" value="<?php echo htmlspecialchars($mesures['longueur_de_buste']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="tour_de_bras" class="form-label">Tour de bras</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_bras" id="tour_de_bras" value="<?php echo htmlspecialchars($mesures['tour_de_bras']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="manche" class="form-label">Manche</label>
                <input type="number" step="0.01" class="form-control" name="manche" id="manche" value="<?php echo htmlspecialchars($mesures['manche']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="tour_de_poignet" class="form-label">Tour de poignet</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_poignet" id="tour_de_poignet" value="<?php echo htmlspecialchars($mesures['tour_de_poignet']); ?>" required />
            </div>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-md-3">
                <label for="tour_de_taille" class="form-label">Tour de taille</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_taille" id="tour_de_taille" value="<?php echo htmlspecialchars($mesures['tour_de_taille']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="hauteur_de_taille" class="form-label">Hauteur de taille</label>
                <input type="number" step="0.01" class="form-control" name="hauteur_de_taille" id="hauteur_de_taille" value="<?php echo htmlspecialchars($mesures['hauteur_de_taille']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="tour_de_bassin" class="form-label">Tour de bassin</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_bassin" id="tour_de_bassin" value="<?php echo htmlspecialchars($mesures['tour_de_bassin']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="hauteur_de_bassin" class="form-label">Hauteur de bassin</label>
                <input type="number" step="0.01" class="form-control" name="hauteur_de_bassin" id="hauteur_de_bassin" value="<?php echo htmlspecialchars($mesures['hauteur_de_bassin']); ?>" required />
            </div>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-md-3">
                <label for="tour_cuisse" class="form-label">Tour de cuisse</label>
                <input type="number" step="0.01" class="form-control" name="tour_cuisse" id="tour_cuisse" value="<?php echo htmlspecialchars($mesures['tour_cuisse']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="tour_genou" class="form-label">Tour de genou</label>
                <input type="number" step="0.01" class="form-control" name="tour_genou" id="tour_genou" value="<?php echo htmlspecialchars($mesures['tour_genou']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="tour_mollet" class="form-label">Tour de mollet</label>
                <input type="number" step="0.01" class="form-control" name="tour_mollet" id="tour_mollet" value="<?php echo htmlspecialchars($mesures['tour_mollet']); ?>" required />
            </div>
            <div class="col-md-3">
                <label for="tour_cheville" class="form-label">Tour de cheville</label>
                <input type="number" step="0.01" class="form-control" name="tour_cheville" id="tour_cheville" value="<?php echo htmlspecialchars($mesures['tour_cheville']); ?>" required />
            </div>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-md-3">
                <label for="longueur_total" class="form-label">Longueur totale</label>
                <input type="number" step="0.01" class="form-control" name="longueur_total" id="longueur_total" value="<?php echo htmlspecialchars($mesures['longueur_total']); ?>" required />
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn-custom" name="updateM">Enregistrer les modifications</button>
            <a href="indx.php?page=viewAlCustomer" class="btn-update">Annuler</a>
        </div>
    </form>
</div>


