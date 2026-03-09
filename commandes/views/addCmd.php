<?php
// Connexion à la base de données avec gestion des erreurs
try {
    // Création d'une nouvelle instance PDO pour se connecter à la base de données 'couture'
    $db = new PDO('mysql:host=localhost;dbname=couture', 'root', '');
    // Définition du mode de gestion des erreurs pour afficher les exceptions
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Affichage de l'erreur en cas d'échec de connexion
    echo "Error: " . $e->getMessage();
    exit();
}

// Récupération des clients dans la base de données
$clients = $db->query("SELECT id, nom_client FROM client")->fetchAll();

// Traitement du formulaire d'ajout de commande
if (isset($_POST['addCmd'])) {
    // Récupération des données du formulaire
    $modele = $_POST['modele'];
    $montant = $_POST['montant'];
    $percu = $_POST['percu'];
    $date_livraison = $_POST['date_livraison'];
    $etat = $_POST['etat'];
    $description = $_POST['description'];
    $id_client = $_POST['id_client'];

    // Vérification que les champs obligatoires ne sont pas vides
    if (!empty($id_client) && !empty($modele) && !empty($montant) && !empty($etat) && !empty($percu)) {
        // Préparation de la requête d'insertion dans la base de données
        $req = $db->prepare("INSERT INTO commandes (client_id, modele, montant, percu, date_livraison, description, etat)
                             VALUES(?,?,?,?,?,?,?)");
        // Exécution de la requête avec les données fournies
        $req->execute([$id_client, $modele, $montant, $percu, $date_livraison, $description, $etat]);
        
        // Vérification de l'exécution de la requête et définition du statut de la commande
        if ($req) {
            $a = 0; // Succès
        } else {
            $a = 1; // Échec
        }
    } else {
        // Message d'erreur si certains champs obligatoires sont vides
        $message = "Certains champs sont obligatoires";
    }
}
?>

<!-- Formulaire HTML pour l'ajout d'une nouvelle commande -->
<!-- Le formulaire permet de saisir les informations relatives à la commande -->

<style>
    /* Style de base pour la mise en forme du formulaire */
    .form-container {
        background-color: #ffffff;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
        max-width: 1000px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Titre du formulaire */
    #title {
        font-size: 2rem;
        color: #008000;
        text-align: center;
        margin-bottom: 20px;
        font-weight: bold;
        text-transform: uppercase;
    }

    /* Champs du formulaire */
    .form-control, .form-select, textarea {
        border-radius: 10px;
        border: 1px solid #ddd;
        padding: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
        border-color: #008000;
        box-shadow: 0 0 10px rgba(0, 128, 0, 0.2);
        outline: none;
    }

    /* Style des boutons */
    .btn-custom {
        background-color: #008000;
        color: white;
        width: 100%;
        border-radius: 8px;
        padding: 15px;
        text-transform: uppercase;
        font-weight: bold;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn-custom:hover {
        background-color: #006400;
        cursor: pointer;
    }

    .btn-back {
        background-color: #ffffff;
        color: #008000;
        font-weight: bold;
        padding: 12px 16px;
        border-radius: 8px;
        transition: background-color 0.3s ease;
        border: 2px solid #008000;
    }

    .btn-back:hover {
        background-color: #f0f0f0;
        border-color: #006400;
    }

    /* Labels du formulaire */
    .form-label {
        font-weight: 600;
        font-size: 1.1rem;
        color: #333;
    }

    /* Espacement et disposition des éléments */
    .col-md-12, .col-md-6 {
        margin-bottom: 10px;
    }

    .col-md-1 {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .col-md-1.offset-md-10 {
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    /* Redimensionnement du textarea */
    textarea {
        resize: vertical;
    }
</style>

<!-- Structure du formulaire HTML -->
<div class="container">
    <div class="form-container">
        <h2 id="title">Ajouter une Commande</h2>
        <form action="" method="post" class="row g-3" id="formClient">
            
            <!-- Champ Modèle -->
            <div class="col-md-12 form-group">
                <label for="modele" class="form-label">Modèle</label>
                <input type="text" class="form-control" name="modele" id="modele" required />
            </div>

            <!-- Champ Montant -->
            <div class="col-md-6 form-group">
                <label for="montant" class="form-label">Montant</label>
                <input type="number" class="form-control" name="montant" id="montant" required />
            </div>

            <!-- Champ Perçu -->
            <div class="col-md-6 form-group">
                <label for="percu" class="form-label">Perçu</label>
                <input type="number" class="form-control" name="percu" id="percu" required />
            </div>

            <!-- Champ Date de Livraison -->
            <div class="col-md-6 form-group">
                <label for="date_livraison" class="form-label">Date de Livraison</label>
                <input type="date" class="form-control" name="date_livraison" id="date_livraison" required />
            </div>

            <!-- Champ Etat -->
            <div class="col-md-6 form-group">
                <label for="etat" class="form-label">État</label>
                <select id="etat" name="etat" class="form-select" required>
                    <option hidden>Choisir...</option>
                    <option value="Non commencé">Non commencé</option>
                    <option value="En cours">En cours de préparation</option>
                    <option value="En attente">En attente de réalisation</option>
                </select>
            </div>

            <!-- Champ Description -->
            <div class="col-md-12 form-group">
                <label for="description" class="form-label">Description de la commande</label>
                <textarea name="description" id="description" class="form-control" rows="5" required></textarea>
            </div>

            <!-- Champ Client -->
            <div class="col-md-12 form-group">
                <label for="id_client" class="form-label">Client</label>
                <select id="id_client" name="id_client" class="form-select" required>
                    <option hidden>Sélectionner un client</option>
                    <?php foreach ($clients as $client) { ?>
                        <option value="<?= $client['id'] ?>"> <?= $client['nom_client'] ?></option>
                    <?php } ?>
                </select>
            </div>

            <!-- Bouton Retour -->
            <div class="col-md-1">
                <a href="<?= $_SERVER['HTTP_REFERER'] ?? 'home.php' ?>" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <!-- Bouton Ajouter -->
            <div class="col-md-1 offset-md-10">
                <button type="submit" class="btn btn-custom" name="addCmd" id="addCmd">
                    Ajouter <i class="fas fa-plus"></i>
                </button>
            </div>

        </form>
    </div>
</div>