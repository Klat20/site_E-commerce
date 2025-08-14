<?php 
session_start();
// appaele de la connexion a la base de donné
     require_once("config/db_connexion.php");
    //  appele de mes fonction
     require("fonction/fonction.php");
   //me renvoie le fichier dans lequel je me trouve  
     $user1="U0001";    //id du premier client de lma base de donne
     $error=[];//tableau d'erreur
    if (isset($_POST['submit'])) //verifie si le boutton envoyer est active
    {
      extract($_POST);
      //expression regulier pour verifier si le numero du client est valide
      $expression="/^(6[2]|6[5-9])([0-9]{7})/";
      $recherche_expression=preg_match($expression,$numero);
      //verifier les different erreu que peut entrer le client.
      if (!verifier_tous_champ([$Nom,$prenom,$email,$numero,$passwor,$passwor_confirmer,$pseudo])) 
      {
       $error['tout_les_champ']= 'svp il faut remplir tout les champs</br>';
       
      }
      else
      {
        $sql="SELECT * FROM user";
        $execute_sql=requette($sql);
        // var_dump($a->email);
        // die;
        foreach($execute_sql as $a)
        {
          $recup_email=$a->email;
          $recup_pseudo=$a->pseudo;
        }
       
        if( $recup_email==$email)
        {
          $error['identique']= 'cette email existe déja</br>'; 
        }
        if($recup_pseudo==$pseudo)
        {
          $error['identique1']= 'ce pseudo existe deja</br>'; 
        }
        if(mb_strlen($Nom)<4)
        {
         $error['nom']= 'le nom est incorrect</br>'; 
          
        }

        if(filter_var($email,FILTER_VALIDATE_EMAIL)==false) 
        {
         $error['email']='email est incorrect</br>';
        }
        if($pseudo<3)
        {
          $error['speudo']='le speudo est incorrect</br>';
        }

        if( mb_strlen($prenom)<4)
        {
           $error['prenom']='prenom est incorrect</br>';
        }
        if(exclus_elemenets($passwor)==1 || mb_strlen($passwor)<8)
        {
         $error['passwor']='mots de passe incorrect </br>'; 
        }
        if($passwor!=$passwor_confirmer)
        {
          $error['confirmer']=' votre mots de passae doit etre iddentique au premier </br>';  
        }
        if(mb_strlen($numero)!=9 ||  $recherche_expression==0 ) 
        {
         $error['numero']='le numero est incorrect </br>';   
        }
        if(empty($error))
        {
          //requete pour donner id au noveau client
            $requette_user="SELECT * FROM user order by date_create DESC LIMIT 1";
            $execute_requette=requette($requette_user);
           
           foreach($execute_requette as $i)
           {
              $recup_id_user = $i->id_user;
              // $recup_id_type_user = $i->id_type_user;
            }
          $new_id_user=incremente_id($recup_id_user, $user1);
         
        //   $requette_type_user="SELECT * FROM type_user WHERE nom_type_user=?";
        //   $execute_requette_type_user=requette($requette_type_user,['User']);

        //   $new_id_type_user=$execute_requette_type_user->id_type_user;
         
         
           
          //requete pour entrer les information du client dans la base donne 
          $requette_inser_user = $db->prepare("INSERT INTO user ( id_user, nom_user, num_user, email, mots_passe,pseudo) VALUES (?,?,?,?,?,?)");
          $requette_inser_user->execute([$new_id_user,"$Nom $prenom",$numero,$email,MD5($passwor),$pseudo]);  
        }
    } 
    }
    require("views/inscription.views.php");
 ?>