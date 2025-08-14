<?php 
session_start();
    require_once("config/db_connexion.php");
    require("fonction/fonction.php");
    //tableau d'erreur
    $error=[];
    //tableau du message de validation
    $tab_connexion=[];
    

   
    //verifie si le boutton envoyer est active
    if (isset($_POST['submit']))
    { 
      extract($_POST);
     if (!verifier_tous_champ([$passwor,$email]))
     {
        $error['erreur']='veillez remplir tous les champs svp<br/>';
     }
     else
     {
      if( $email<3)
      {
        $error['erreur']='votre email ou  pseudo est incorrect<br/>';
      }
     
     if(exclus_elemenets($passwor)==1 || mb_strlen($passwor)<8)
     {
      $error['pass']='votre mots de passe est incorrect<br/>';
     }
     
    if(empty($error)) 
    {
    
            $requette_user="SELECT * FROM user WHERE (email=:valeur OR pseudo=:valeur) AND mots_passe=:pass";
            $execute_requette_user1=requette($requette_user,["valeur"=>$email,"pass"=>MD5($passwor)]);
            $recup_id_user =$execute_requette_user1->id_user;
            $_SESSION['id_user']=$recup_id_user;
               
            
             $_SESSION['user_connecté']="connected";
            
             header('Location:http://localhost/site_equipement/index.php?id_user='.$_SESSION['id_user'].'');
          
        }
        
       
     }
   
    }
      require("views/connexion.views.php");
 ?>