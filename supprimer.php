<?php 

session_start();
        //  appele de ma connexion a la base de donnée
          require_once("config/db_connexion.php");
        //   appele de mes fonction
          require("fonction/fonction.php");
          $id=$_GET["id"];
          $requette="SELECT * FROM equipement inner join reservation on equipement.id_equip=reservation.id_equip WHERE reservation.id_equip=?";
          $execut_requette=requette( $requette,[$id]);
          $newstocke=$execut_requette->stocke +  $execut_requette->quantite;
          $requette_update="UPDATE equipement set stocke=? WHERE id_equip=?";
          $execute_requette_update=requette($requette_update,[ $newstocke,$_GET['id']]);
          $requet=$db->prepare("DELETE FROM reservation WHERE id_equip=? ");
          $requet->execute([$id]);
          header('Location:http://localhost/site_equipement/panier.php?id_user='.$_SESSION['id_user']);
die();  
          ?>