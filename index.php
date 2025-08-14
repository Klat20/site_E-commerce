<?php
          session_start();
        //  appele de ma connexion a la base de donnée
          require_once("config/db_connexion.php");
        //   appele de mes fonction
          require("fonction/fonction.php");
          //REQUETE POUR LES CATEGORIES
          $parpage=4;
          $tab=[];
         
       
        $sql="SELECT * FROM secteur order by date_create DESC ";
          $cat=requette( $sql);
          foreach($cat as $key) {
           
      

        // var_dump($_SESSION['user_connecté']);
        // die;
        if(!empty($_SESSION['user_connecté'])){
        $boutton=boutton_desactif( $_SESSION['user_connecté'],'connected');
     
        if($boutton=="enabled" )
          {
            $link="?id_user=".$_SESSION['id_user']."&";
          }
          else
          {
            $link="?";
          }
        }else{
          $_SESSION['user_connecté']="disconned";
          $boutton=boutton_desactif( $_SESSION['user_connecté'],'connected');
     
          if($boutton=="enabled" )
            {
              $link="?id_user=".$_SESSION['id_user']."&";
            }
            else
            {
              $link="?";
            }

        }
      
      
    }   
         
       
          require("views/index.views.php");
       
        ?>
        