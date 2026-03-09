<?php
    try{
     $db = new PDO('mysql:host=localhost;dbname=couture','root','');
      $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      //insertion
      if(isset($_POST['create'])){
    
        $modele= $_POST['modele'];
        $montant = $_POST['montant'];
        $percu = $_POST['percu'];
        $nbre_article = $_POST['nbre_article'];
        $date_livraison = $_POST['date_livraison'];
        $etat = $_POST['etat'];
        $reste = (int)$montant - (int)$percu;
      
        
       if( !empty($modele) && !empty($montant) && !empty($percu) && !empty($nbre_article) && !empty($date_livraison) && !empty($etat)){
          $req = $db->prepare("INSERT INTO `commande` ( `modele`, `montant`, `percu`, `reste`, `nbre-article`, `date_livraison`, `etat`) VALUES 
          (:modele, :montant, :percu, :reste, :nbre_article, :date_livraison, :etat)");
      
            $req->bindParam(':modele', $modele);
            $req->bindParam(':montant', $montant);
            $req->bindParam(':percu', $percu);
            $req->bindParam(':reste', $reste);
            $req->bindParam(':nbre_article', $nbre_article);
            $req->bindParam(':date_livraison', $date_livraison);
            $req->bindParam(':etat', $etat);
          $result=$req->execute();
       }
      }
      

      // affichage
      $sql=$db->prepare("SELECT `id`, `modele`, `montant`, `percu`, `reste`,`nbre-article`, `date_livraison`, `etat` FROM commandes"); 
     $sql->execute(); 
     $dateActuelle = new DateTime();
    if($sql->execute()){
      $commande = $sql->fetchAll(PDO::FETCH_ASSOC);
    }else{
      throw new Exception(" erreur de recuperation");
    }
   }catch(PDOException $e)  
      { echo "error". $e->getMessage();
         exit();
     } 
?>