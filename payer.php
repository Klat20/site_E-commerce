<?php 
session_start();
// appaele de la connexion a la base de donné
require_once("config/db_connexion.php");
//  appele de mes fonction
require("fonction/fonction.php");
$requete_payer="SELECT * FROM reservation inner join equipement on reservation.id_equip=equipement.id_equip WHERE id_user=?";
$execut_payer=requette($requete_payer,[$_SESSION['id_user']]);
$mont=0;
$reg="/^(6[7-9]|65)([0-9]{7})/";

// var_dump($execut_panier);
// die;
// header('Location:http://localhost/site_equipement/panier.php');
// die();  
if (isset($_POST['submit']))  
{ 
  extract($_POST);
  $recherche_expression=preg_match($reg,$numero);
  if($Montant==0)
  {
    $error['quantite_zero']="votre prix n'est pas compatible a votre facture </br>";
  }
  elseif (!verifier_tous_champ([$Montant,$numero])) 
  {
    $error['verifier_tous_champ']= "svp il faut remplir tout les champs</br>";
  }
  else
  {
    if($Montant<0) 
    {
      $error['quantite']= ' le montant est incorrecte </br>';   
    }
    if($recherche_expression==0 ) 
    {
     $error['numero']='vous pouvez faire les depot uniquement avec orange ou mtn </br>';   
    }
    
    
   
}
}
         require("views/payer.views.php");
 ?>