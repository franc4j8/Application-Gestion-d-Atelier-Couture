
<?php
// Connexion à la base de données
try {
    $db = new PDO('mysql:host=localhost;dbname=couture', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (isset($_POST['addCustomer'])) {
    // Récupération des données du formulaire
    $nom_client = $_POST['nom_client'];
    $num_client = $_POST['num_client'];
    $email_client = $_POST['email_client'];
    $adresse_physique = $_POST['adresse_physique'];
    $notes_special = $_POST['notes_special'];
    
    // Mesures du client
    $tour_de_cou = $_POST['tour_de_cou'];
    $carrure = $_POST['carrure'];
    $tour_de_poitrine = $_POST['tour_de_poitrine'];
    $hauteur_poitrine = $_POST['hauteur_poitrine'];
    $tour_de_dessous_poitrine = $_POST['tour_de_dessous_poitrine'];
    $longueur_entrejambe = $_POST['longueur_entrejambe'];
    $largeur_de_dos = $_POST['largeur_de_dos'];
    $longueur_de_dos = $_POST['longueur_de_dos'];
    $longueur_de_buste = $_POST['longueur_de_buste'];
    $tour_de_bras = $_POST['tour_de_bras'];
    $manche = $_POST['manche'];
    $tour_de_poignet = $_POST['tour_de_poignet'];
    $tour_de_taille = $_POST['tour_de_taille'];
    $hauteur_de_taille = $_POST['hauteur_de_taille'];
    $tour_de_bassin = $_POST['tour_de_bassin'];
    $hauteur_de_bassin = $_POST['hauteur_de_bassin'];
    $tour_cuisse = $_POST['tour_cuisse'];
    $tour_genou = $_POST['tour_genou'];
    $tour_de_mollet = $_POST['tour_de_mollet'];
    $tour_cheville = $_POST['tour_cheville'];
    $longueur_total = $_POST['longueur_total'];

    try {
        $db->beginTransaction();
        
        // Insertion du client
        $requete = $db->prepare("INSERT INTO client (nom_client, num_client, email_client, adresse_physique, notes_special) VALUES (?, ?, ?, ?, ?)");
        $requete->execute([$nom_client, $num_client, $email_client, $adresse_physique, $notes_special]);

        // Récupération de l'ID du client ajouté
        $id_client = $db->lastInsertId();

        // Insertion des mesures du client
        $requete = $db->prepare("INSERT INTO mesure_client (id_client, tour_de_cou, carrure, tour_de_poitrine,
         hauteur_poitrine, tour_de_dessous_poitrine, longueur_entrejambe, largeur_de_dos, longueur_de_dos, 
         longueur_de_buste, tour_de_bras, manche, tour_de_poignet, tour_de_taille, hauteur_de_taille, tour_de_bassin, 
         hauteur_de_bassin, tour_cuisse, tour_genou, tour_mollet, tour_cheville, longueur_total)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $requete->execute([$id_client, $tour_de_cou, $carrure, $tour_de_poitrine, $hauteur_poitrine, 
        $tour_de_dessous_poitrine, $longueur_entrejambe, $largeur_de_dos, $longueur_de_dos, $longueur_de_buste,
         $tour_de_bras, $manche, $tour_de_poignet, $tour_de_taille, $hauteur_de_taille, $tour_de_bassin, $hauteur_de_bassin,
          $tour_cuisse, $tour_genou, $tour_de_mollet, $tour_cheville, $longueur_total]);

        // Commit de la transaction
        $db->commit();
        $message = "Données enregistrées avec succès !";
    } catch (PDOException $e) {
        $db->rollBack();
        die("Erreur : " . $e->getMessage());
    }
}
?>

<!-- HTML pour le formulaire -->
<div class="container">
    <form method="POST" action="">
        <h2 class="text-center my-4 text-success">Informations du Client</h2>
        <!-- Informations du client -->
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nom_client" class="form-label">Nom du client</label>
                <input type="text" class="form-control" name="nom_client" id="nom_client"placeholder="Nom complet" required />
            </div>
            <div class="col-md-6">
                <label for="num_client" class="form-label">Numéro du client</label>
                <input type="text" class="form-control" name="num_client" id="num_client"placeholder="Numero de téléphone" required />
            </div>
            <div class="col-md-6">
                <label for="email_client" class="form-label">Email du client</label>
                <input type="email" class="form-control" name="email_client" id="email_client" placeholder="Email" required />
            </div>
            <div class="col-md-6">
                <label for="adresse_physique" class="form-label">Adresse physique</label>
                <input type="text" class="form-control" name="adresse_physique" id="adresse_physique" placeholder="Adresse complet" required />
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-12">
                <label for="notes_special" class="form-label">Notes spéciales</label>
                <textarea class="form-control" name="notes_special" id="notes_special" rows="4"placeholder="Ajouter des notes"></textarea>
            </div>
        </div>
        
        <h2 class="text-center my-4 text-success">Mesures du Client</h2>
        <!-- Mesures du client -->
        <div class="row g-3">
            <div class="col-md-3">
                <label for="tour_de_cou" class="form-label">Tour de cou</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_cou" id="tour_de_cou" placeholder="Ex: 40.5" />
            </div>
            <div class="col-md-3">
                <label for="carrure" class="form-label">Carrure</label>
                <input type="number" step="0.01" class="form-control" name="carrure" id="carrure" placeholder="Ex: 45.3" />
            </div>
            <div class="col-md-3">
                <label for="tour_de_poitrine" class="form-label">Tour de poitrine</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_poitrine" id="tour_de_poitrine" placeholder="Ex: 90.0" />
            </div>
            <div class="col-md-3">
                <label for="hauteur_poitrine" class="form-label">Hauteur poitrine</label>
                <input type="number" step="0.01" class="form-control" name="hauteur_poitrine" id="hauteur_poitrine" placeholder="Ex: 60.0" />
            </div>
        </div>
        
        <!-- Autres mesures -->
        <div class="row g-3">
            <div class="col-md-3">
                <label for="tour_de_dessous_poitrine" class="form-label">Tour de dessous poitrine</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_dessous_poitrine" id="tour_de_dessous_poitrine" placeholder="Ex: 85.0" />
            </div>
            <div class="col-md-3">
                <label for="longueur_entrejambe" class="form-label">Longueur entrejambe</label>
                <input type="number" step="0.01" class="form-control" name="longueur_entrejambe" id="longueur_entrejambe" placeholder="Ex: 80.0" />
            </div>
            <div class="col-md-3">
                <label for="largeur_de_dos" class="form-label">Largeur de dos</label>
                <input type="number" step="0.01" class="form-control" name="largeur_de_dos" id="largeur_de_dos" placeholder="Ex: 35.0" />
            </div>
            <div class="col-md-3">
                <label for="longueur_de_dos" class="form-label">Longueur de dos</label>
                <input type="number" step="0.01" class="form-control" name="longueur_de_dos" id="longueur_de_dos" placeholder="Ex: 50.0" />
            </div>
        </div>

        <!-- Dernière rangée -->
        <div class="row g-3">
            <div class="col-md-3">
                <label for="longueur_de_buste" class="form-label">Longueur de buste</label>
                <input type="number" step="0.01" class="form-control" name="longueur_de_buste" id="longueur_de_buste" placeholder="Ex: 55.0" />
            </div>
            <div class="col-md-3">
                <label for="tour_de_bras" class="form-label">Tour de bras</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_bras" id="tour_de_bras" placeholder="Ex: 30.0" />
            </div>
            <div class="col-md-3">
                <label for="manche" class="form-label">Manche</label>
                <input type="number" step="0.01" class="form-control" name="manche" id="manche" placeholder="Ex: 60.0" />
            </div>
            <div class="col-md-3">
                <label for="tour_de_poignet" class="form-label">Tour de poignet</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_poignet" id="tour_de_poignet" placeholder="Ex: 18.0" />
            </div>
        </div>

        <!-- Dernière section -->
        <div class="row g-3">
            <div class="col-md-3">
                <label for="tour_de_taille" class="form-label">Tour de taille</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_taille" id="tour_de_taille" placeholder="Ex: 70.0" />
            </div>
            <div class="col-md-3">
                <label for="hauteur_de_taille" class="form-label">Hauteur de taille</label>
                <input type="number" step="0.01" class="form-control" name="hauteur_de_taille" id="hauteur_de_taille" placeholder="Ex: 40.0" />
            </div>
            <div class="col-md-3">
                <label for="tour_de_bassin" class="form-label">Tour de bassin</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_bassin" id="tour_de_bassin" placeholder="Ex: 90.0" />
            </div>
            <div class="col-md-3">
                <label for="hauteur_de_bassin" class="form-label">Hauteur de bassin</label>
                <input type="number" step="0.01" class="form-control" name="hauteur_de_bassin" id="hauteur_de_bassin" placeholder="Ex: 50.0" />
            </div>
        </div>

        <!-- Autres mesures -->
        <div class="row g-3">
            <div class="col-md-3">
                <label for="tour_cuisse" class="form-label">Tour de cuisse</label>
                <input type="number" step="0.01" class="form-control" name="tour_cuisse" id="tour_cuisse" placeholder="Ex: 50.0" />
            </div>
            <div class="col-md-3">
                <label for="tour_genou" class="form-label">Tour de genou</label>
                <input type="number" step="0.01" class="form-control" name="tour_genou" id="tour_genou" placeholder="Ex: 45.0" />
            </div>
            <div class="col-md-3">
                <label for="tour_de_mollet" class="form-label">Tour de mollet</label>
                <input type="number" step="0.01" class="form-control" name="tour_de_mollet" id="tour_de_mollet" placeholder="Ex: 40.0" />
            </div>
            <div class="col-md-3">
                <label for="tour_cheville" class="form-label">Tour de cheville</label>
                <input type="number" step="0.01" class="form-control" name="tour_cheville" id="tour_cheville" placeholder="Ex: 30.0" />
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <label for="longueur_total" class="form-label">Longueur totale</label>
                <input type="number" step="0.01" class="form-control" name="longueur_total" id="longueur_total" placeholder="Ex: 170.0" />
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" name="addCustomer" class="btn btn-success">Enregistrer les données</button>
        </div>
    </form>
    <?php if (isset($message)) echo "<div class='alert alert-success mt-3'>$message</div>"; ?>
</div>





<style>
   
  
/* --------- Form Container --------- */
.form-container {
    width: 100%;
    background: white;
    padding: 0px;
    border-radius: 12px;
    box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

.form-container:hover {
    transform: scale(1.02);
}

#title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    color: #333;
    margin-bottom: 20px;
    letter-spacing: 1px;
}


.form-label {
    font-size: 12x;
    font-weight: 600;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 8x;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s;
    background: #f9f9f9;
}

.form-control:focus {
    border-color: #2ecc71;
    box-shadow: 0px 0px 8px rgba(46, 204, 113, 0.6);
    background: white;
}

/* --------- Buttons --------- */
.btn {
    display: inline-block;
    width: 100%;
    padding: 8px;
    font-size: 16px;
    font-weight: bold;
    text-transform: uppercase;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    transform: translateY(-2px);
}

/* Submit Button */
#addCustomer {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: white;
}

#addCustomer:hover {
    background: linear-gradient(135deg, #27ae60, #219150);
}


.btn-back {
            background-color: #ffffff;
            color: #008000;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            border: 2px solid #008000;
        }

        .btn-back:hover {
            background-color: #f0f0f0;
            border-color: #006400;
        }

/* --------- Responsive Design --------- */
@media (max-width: 992px) {
    .form-container {
        width: 80%;
    }
}

@media (max-width: 600px) {
    .form-container {
        width: 90%;
        padding: 20px;
    }

    #title {
        font-size: 20px;
    }
}
.myform{
  width: 100%;
  max-width:1100px ;
}

   </style>





