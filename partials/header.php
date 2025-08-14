<?php 
function veri_acti($nom_page)
{
  $url=$_SERVER['SCRIPT_FILENAME'];
  $separer_url=explode('/',$url);
  $name_fichier=array_pop($separer_url);
  if($name_fichier=="$nom_page.php")
  {
    return 1;
  }
  else
  {
    return 0;
  }
  
}
$url=$_SERVER['SCRIPT_FILENAME'];
$separer_url=explode('/',$url);
$last_name=array_pop($separer_url);
$name_fichier=substr($last_name,0,-4);
?>


<html>
  <head>  
  <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Nunito+Sans:300,400,600,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/A.ionicons.min.css+style.css,Mcc.n3vIwf855S.css.pagespeed.cf.R7-cS4vhDP.css" />

		<link rel="stylesheet" href="bootstrap-5.1.3-dist/css/bootstrap.css" />
    <link rel="stylesheet" href="bootstrap-5.1.3-dist/css/mystyle.css" />
    <?php if(veri_acti("index")==1){ ?> <title > Equipsportif </title> <?php  }if(veri_acti("inscription")==1){ ?>  <title >Equipsportif_<?php echo $name_fichier; ?></title> <?php }if(veri_acti("connexion")==1){ ?> <title >Equipsportif_<?php echo $name_fichier; ?> </title> <?php }if(veri_acti("panier")==1 ){ ?><title >Equipsportif_<?php echo $name_fichier; ?> </title>  <?php }if(veri_acti("payer")==1 ){ ?><title >Equipsportif_<?php echo $name_fichier; ?> </title>  <?php }if(veri_acti("modifierquant")==1 ){ ?><title >Equipsportif_<?php echo $name_fichier; ?> </title> <?php }if(veri_acti("reserver")==1 ){ ?><title >Equipsportif_<?php echo $name_fichier; ?> </title> <?php } ?> 

    
   
		

  </head>
  <body>
    <?php
      require("partials/menu.php");
    ?>
  