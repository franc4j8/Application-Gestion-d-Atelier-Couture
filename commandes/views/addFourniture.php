<?php

require "backend/connexion.php";

if(isset($_POST['addFourniture'])){
  //recuperation des informations
$nom_article = $_POST['nom_article'];
$qte = $_POST['qte'];
$montant = $_POST['montant'];
$founisseur = $_POST['founisseur'];
$email_four = $_POST['email_four'];
$tel_fourn = $_POST['tel_fourn'];
if(!empty($nom_article)&& !empty($qte)&& !empty($montant)&& !empty($founisseur)&& !empty($email_four)&& !empty($tel_fourn)){
  $sql =$db->prepare("INSERT INTO accessoire(nom_article,	qte,	founisseur,	email_four,	tel_fourn,	montant) 
  VALUES(?, ?, ?, ?, ?, ?)");
 $sql->execute([$nom_article, $qte, $founisseur, $email_four, $tel_fourn, $montant]);
//  header("Location: indx.php?page=viewAlCmd");
//  exit();                 
  // if($sql->execute()){
  //   echo json_encode(["status"=>"success","message"=>"commande ajoutée avec succès !"]);
  // }else{
  //   echo json_encode(["status"=>"error","message"=>"Erreur lors de l'insertion "]);
  // }
  
}
}
 
?>
<!-- <style>
  .form-control,.form-select{
    background-color: black;
    outline:none;
    color: #f4f4f4;
    font:bold;
    font-size:15px;
    height: 70px;
    border-radius:3px ;
    border:1px solid rgba(95, 92, 84, 0.8);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.6);
    transition: all 0.3s ease-in-out;
  }
  .form-label{
    color: #f4f4f4;
    font-size:10px;
  }
  input:focus{
    background-color:rgba(255, 255, 255, 0.56);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.8);
  }
  select:focus{
    background-color:rgba(0, 0, 0, 0.56);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.8);
  }
  #title{
    color:rgb(186, 145, 33);
    margin-right: 10%;
    text-transform:uppercase;
    text-shadow: 0px 5px 20px rgba(186, 145, 33, 0.8);
  }
 
 
</style> -->
 <!-- <div class="row">
 <form
              action=""
              method="post"
              id="addFourniture"
            >
            <h2 id="title"> ajouter une nouvelle fourniture</h2>
            <br>
              <div class="col-md-12">
                <label for="nom_article" class="form-label">Nom de l'accessoire</label>
                <input
                  type="text"
                  class="form-control"
                  name="nom_article"
                  id="nom_article"
                />
              </div>
              <br>
              <div class="col-md-6">
                <label for="qte" class="form-label">Quantité</label>
                <input
                  type="number"
                  class="form-control"
                  name="qte"
                  id="qte"
                />
              </div>
              <div class="col-md-6">
                <label for="montant" class="form-label">Montant</label>
                <input
                  type="number"
                  class="form-control"
                  name="montant"
                  id="montant"
                  style=" border:2px solid white;"
                />
              </div>
              <div class="col-md-12">
                <label for="founisseur" class="form-label">Nom de fournisseur</label>
                <input
                  type="text"
                  class="form-control"
                  name="founisseur"
                  id="founisseur"
                 
                />
              </div>
              <br>
              <div class="col-md-12">
                <label for="tel_fourn" class="form-label"
                  >Numero du fournisseur</label
                >
                <input
                  type="tel"
                  class="form-control"
                  name="tel_fourn"
                  id="tel_fourn"
                   style=" border:2px solid white;"
                />
              </div>
              <div class="col-md-12">
                <label for="email_four" class="form-label"
                  >Email  du fournisseur</label
                >
                <input
                  type="email"
                  class="form-control"
                  name="email_four"
                  id="email_four"
                />
              </div>
              </div>  
              <div></div>
              <br>
              <div class="col-md-1">
              <a
                  href="<?= $_SERVER['HTTP_REFERER'] ?? 'home.php'?>"
                  class="btn"
                  style="background-color:white ;color: black;"
                >
                <i class="fas fa-arrow-left" style="color: black;"></i> Retour
                </a>
            </div>

              <div class="col-md-1 offset-10">
                <button
                  type="submit"
                  class="btn "
                  name="addFourniture"
                  id="addFourniture"
                   style="background: #008000; color:white;"
                >
                Ajouter<i class="fas fa-plus"></i>
                </button>
              </div>          
  </form>
</div> -->

<style>
  .form-container {
    width: 100%;
    margin-top: 10px;
    background: white;
    padding: 30px;
    height: 90vh;
    border-radius: 12px;
    box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

.form-container:hover {
    transform: scale(1.02);
}

/* --------- Form Title --------- */
#title {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* --------- Input Fields --------- */
.form-label {
    font-size: 14px;
    font-weight: 600;
    color: #34495e;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
    height: 60px;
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
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    font-size: 16px;
    font-weight: bold;
    text-transform: uppercase;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.btn i {
    margin-left: 8px;
  
}

/* Submit Button */
.submit-btn {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: white;
    width: 15%;
    padding: 8px 12px;
}

.submit-btn:hover {
    background: linear-gradient(135deg, #27ae60, #219150);
}

/* Back Button */
.back-btn {
            background-color: #ffffff;
            color: #008000;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            border: 2px solid #008000;
        }

        .back-btn:hover {
            background-color: #f0f0f0;
            border-color: #006400;
        }

/* --------- Form Row Styles --------- */
.row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.col-md-12, .col-md-6 {
    width: 100%;
}

@media (min-width: 768px) {
    .col-md-6 {
        width: 48%;
    }
}

/* --------- Form Buttons --------- */
.form-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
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
        font-size: 24px;
    }

    .form-buttons {
        flex-direction: column;
        gap: 10px;
    }

    .btn {
        width: 100%;
    }
}
</style>

<div class="form-container">
        <form action="" method="post" id="addFourniture">
            <h2 id="title">Ajouter une nouvelle fourniture</h2>
    
            <div class="row">
                <!-- Nom de l'accessoire -->
                <div class="col-md-12">
                    <label for="nom_article" class="form-label"><i class="fas fa-toolbox"></i> Nom de l'accessoire</label>
                    <input type="text" class="form-control" name="nom_article" id="nom_article" placeholder="Ex: Fil de couture">
                </div>
    
                <!-- Quantité -->
                <div class="col-md-6">
                    <label for="qte" class="form-label"><i class="fas fa-box"></i> Quantité</label>
                    <input type="number" class="form-control" name="qte" id="qte" min="1" placeholder="Ex: 100">
                </div>
    
                <!-- Montant -->
                <div class="col-md-6">
                    <label for="montant" class="form-label"><i class="fas fa-money-bill-alt"></i> Montant</label>
                    <input type="number" class="form-control" name="montant" id="montant" min="0" placeholder="Ex: 5000">
                </div>
    
                <!-- Nom du fournisseur -->
                <div class="col-md-12">
                    <label for="founisseur" class="form-label"><i class="fas fa-user"></i> Nom du fournisseur</label>
                    <input type="text" class="form-control" name="founisseur" id="founisseur" placeholder="Ex: Tissus Pro">
                </div>
    
                <!-- Numéro du fournisseur -->
                <div class="col-md-6">
                    <label for="tel_fourn" class="form-label"><i class="fas fa-phone"></i> Numéro du fournisseur</label>
                    <input type="tel" class="form-control" name="tel_fourn" id="tel_fourn" placeholder="Ex: 697 123 456">
                </div>
    
                <!-- Email du fournisseur -->
                <div class="col-md-6">
                    <label for="email_four" class="form-label"><i class="fas fa-envelope"></i> Email du fournisseur</label>
                    <input type="email" class="form-control" name="email_four" id="email_four" placeholder="Ex: franc@gmail.com">
                </div>
            </div>
    
            <br>
    
            <!-- Boutons d'action -->
            <div class="form-buttons">
                <a href="<?= $_SERVER['HTTP_REFERER'] ?? 'home.php' ?>" class="btn back-btn">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
    
                <button type="submit" class="btn submit-btn" name="addFourniture" id="addFourniture">
                    Ajouter <i class="fas fa-plus"></i>
                </button>
            </div>
        </form>
    </div>
