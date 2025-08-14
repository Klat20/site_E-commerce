<?php 
   session_start();
   $_SESSION['user_connecté']="deconnexion";

header('Location:http://localhost/site_equipement/index.php');
 ?>