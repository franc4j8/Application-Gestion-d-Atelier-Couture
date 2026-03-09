$(function(){
    $('table').DataTable();

    function validerMontant(){
        var montant = parseFloat(document.getElementById('montant').value);
        var percu = parseFloat(document.getElementById('percu').value);

        if(percu > montant){
            alert("le montant perçu ne peut pas être supérieur au montant total");
            return false; //pour empecher la soumission
        }
        return true;
    } 
})
function swall(){

    
}
 swall();
  function EnvoyerWhatsapp() {
   var nom = document.getElementById("nom_client").value; 
   var modele = document.getElementById("modele").value; 
   var montant = document.getElementById("montant").value; 
   var percu = document.getElementById("percu").value; 
   var reste = document.getElementById("reste").value; 
   var etat = document.getElementById("etat").value; 
   var msg = document.getElementById("msg").value; 
var telephone = document.getElementById("c").value;
var url =
 "https://wa.me/" +692827955+
 "?nom=" +nom + " " +
 "modele : " + modele
 " " +
 "montant :" +
 " " +
 montant +
 +
 "reste :" +
 " " +
 reste +
 ";" +
 " " +
 msg.textContent +
 "%0a";
window.open(url, '_blank').focus();
}
