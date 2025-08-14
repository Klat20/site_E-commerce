<?php 
 session_start();
//  appele de la connexion ala base de donné
    require_once("config/db_connexion.php");
// appele de mes fonction
    require("fonction/fonction.php");
 //pour connaitre le fichier dans lequel je me trouve
    $date_en_cour=date("Y-m-d H:i:s"); //date actuel
    $error=[];//tableau d'erreur
    $valide=[];
    $id_reserv="R0001";//le matricule de la premiere reservation
    $_SESSION['id']=$_GET['id'];
    //requette qui recupere tous les produit element du produit reserver
    $requette_produit="SELECT * FROM equipement inner join  secteur on equipement.id_sect=secteur.id_sect  WHERE equipement.id_equip=?   " ;
    $execut_requette_produit=requette($requette_produit,[$_GET['id']]);
    // var_dump($execut_requette_produit->id_prod);
    // var_dump($_GET['id']);
    // die;
    if( $_GET['id_user']!=$_SESSION['id_user'] || $_GET['id']!=$execut_requette_produit->id_equip)
    {
      header('Location:http://localhost/site_equipement/index.php');
                die();  
                
    }      
    //verifie si le boutton envoyer est active
    if (isset($_POST['submit']))

   
    { 
      extract($_POST);
      
      if($quantite==0)
      {
        $error['quantite_zero']="vous ne pouvez reserver zero produit </br>";
      }
      elseif (!verifier_tous_champ([$quantite])) 
      {
        $error['verifier_tous_champ']= "svp il faut remplir tout les champs</br>";
      }
      else
      {
        if($quantite<0) 
        {
          $error['quantite']= ' le quantite est incorrect </br>';   
        }
        
        $nouveau_stocke=$execut_requette_produit->stocke-$quantite;
        if($nouveau_stocke<0)
        {
          $error['quantite1']= ' le stoke restant de se produit est de ' .$execut_requette_produit->stocke.'</br>';
        }
     
          //verifie si tous les champ sont  et verifie si id_prod existe
        if(empty($error) && (isset($_GET['id'])) &&( $_GET['id_user']==$_SESSION['id_user']) )
        {  
                
            $requette_update=("UPDATE equipement set stocke=? WHERE id_equip=?");
            $execute_requette_update=requette($requette_update,[ $nouveau_stocke,$_GET['id']]);
           

               
               //requete pour avour id de la nouvelle reservation 
                $requette_reservation="SELECT * FROM reservation order by date_create DESC LIMIT 1";
                $execut_requette_reservation=requette($requette_reservation);
                foreach($execut_requette_reservation as $x) 
              {
                $valeur_id_reserv=$x->id_reser; 
              } 
              $requette_reser="SELECT * FROM reservation WHERE id_user=? ";
              $execut_requette_reser=requette($requette_reser,[$_SESSION['id_user']]);
        //       var_dump( $execut_requette_reser);
        // die;

              // $valide['velide']='le quantite est incorrect </br>';
              // requete pour entrer la reservation dans la base de donne
              $new_id_reserv=incremente_id($valeur_id_reserv,$id_reserv);
             
                $requette_insert_reservation = $db->prepare("INSERT INTO reservation (id_reser, id_user, quantite, id_equip  ) VALUES (?,?,?,?)");
                $requette_insert_reservation->execute([$new_id_reserv,$_SESSION['id_user'],$quantite,$_GET['id']]);
                $valide['enregistre']= ' votre reservation est enregistrer </br>';  
               
     
                header('Location:http://localhost/site_equipement/index.php?'.$_SESSION['id_user']);
                die();  
                
        }
        
      }
     
     
      
    }
   
    // if(isset($_GET['id']))
    // {
    //   // les requette qui gere les reservation non confimer apres heures de temp 
    //  $requette_reservation="SELECT * FROM reservation ";
    //   $execut_requette_reservation=requette($requette_reservation);
    //   foreach($execut_requette_reservation as $y) 
    //   {
    //     $date_reserv=$y->date_create;
    //     $date1=new dateTIME( $date_reserv);
    //     $date2=new dateTIME( $date_en_cour);
    //     $difference=$date2->diff($date1);
    //     $heure=$difference->h;
        
    //     // //  var_dump($difference);
    //       if($heure>=4) 
    //       {
    //        $requette_delete_reserv=$db->prepare("DELETE FROM reservation WHERE date_create=?");
    //        $requette_delete_reserv->execute([$date_reserv]);
    //       }  
    //   } 
    // }

    require("views/reservation.views.php");
 
 ?>