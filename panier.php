
<?php 
session_start();
// appaele de la connexion a la base de donné
     require_once("config/db_connexion.php");
         //  appele de mes fonction
         require("fonction/fonction.php");
$requete_panier="SELECT * FROM reservation inner join equipement on reservation.id_equip=equipement.id_equip WHERE id_user=?";
$execut_panier=requette($requete_panier,[$_SESSION['id_user']]);
// var_dump($execut_panier);
// die;
// header('Location:http://localhost/site_equipement/panier.php');
// die();  
         require("views/panier.views.php");
 ?>