<?php 

session_start();
        //  appele de ma connexion a la base de donnée
          require_once("config/db_connexion.php");
        //   appele de mes fonction
          require("fonction/fonction.php");
          $requette_produit="SELECT * FROM equipement inner join  secteur on equipement.id_sect=secteur.id_sect  WHERE equipement.id_equip=?   " ;
          $execut_requette_produit=requette($requette_produit,[$_GET['id']]);

          $requet_resev="SELECT * FROM reservation   WHERE reservation.id_equip=?";
          $execut_requet_reserv=requette( $requet_resev,[$_GET['id']]);
          

          if (isset($_POST['submit']))

    
          { 
            extract($_POST);
           
            if($newquantite==0)
            {
              $error['quantite_zero']="vous ne pouvez reserver zero produit </br>";
            }
            elseif (!verifier_tous_champ([$newquantite])) 
            {
              $error['verifier_tous_champ']= "svp il faut remplir tout les champs</br>";
            }
            else
            {
              if($newquantite<0) 
              {
                $error['quantite']= ' le quantite est incorrect </br>';   
              }
              
              $nouveau_stocke=($execut_requette_produit->stocke +  $execut_requet_reserv->quantite) - $newquantite;
              if($nouveau_stocke<0)
              {
                $error['quantite1']= ' le stoke restant de se produit est de ' .$execut_requette_produit->stocke.'</br>';
              }
              if(empty($error) && (isset($_GET['id'])) &&( $_GET['id_user']==$_SESSION['id_user']) )
        {  
                
            $requette_update=("UPDATE equipement set stocke=? WHERE id_equip=?");
            $execute_requette_update=requette($requette_update,[ $nouveau_stocke,$_GET['id']]);


            $requet_update=("UPDATE reservation set quantite=? WHERE id_equip=?");
            $execute_requet_update=requette($requet_update,[ $newquantite,$_GET['id']]);
            
            header('Location:http://localhost/site_equipement/panier.php?id_user='.$_SESSION['id_user']);
            die();  

            }
          }
        }
           
                




          
         

 require("views/modifierquant.views.php");

          ?>