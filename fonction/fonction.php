<?php

// fonction qui eliemin les caractere speciaux sur le mots de passe
function exclus_elemenets($pas)
{
  $ges="/[@\.\;\?\!\:\'\=\,\' ']+/";
  $rex=preg_match($ges,$pas);
  if( $rex!=0)
  {
    return 1;
  }
  else
  {
   
    return 0;
  }
}
//fonction pour verifier si les chaine de caractere son vide
function verifier_champ($valeur)
{

   if(empty(trim($valeur,"  ")))
   {
     return 1;   
   }
   else
   {
     return 0;
   }
   
}

//fonction pour verifier si le nom , le emeil, et le commenetaire est vide
function verifier_tous_champ(array $no)
{
 
  if (!empty($no))
  {  $t=true;
    foreach($no as $keys)
    {
      if(verifier_champ($keys)==1)
      {
       $t=false;
      }  
    }
  }
  else
  {
   $t=false;
  }
  return $t;
}
//fonction qui verifie si un element d'un tableau existe dans  un autre
function test(array $no,array $to)
{
  foreach($no as $ke=>$value)
  {
    foreach($to as $key=>$valu)
    {
      if($value==$valu)
      {
        return $valu;
      }
      else
      {
        return 0;
      }
    }
  }
}
//FONCTION DE CONNECTION A LA BASE DE DONNE
function connexion($e_commerce,$local,$root)
{
  define("DBNAME",$e_commerce);
  define("DBHOST",$local);
  define("DBUSER",$root);
  define("DBPASSE","");

  try
  {
    $db=new PDO("mysql:host=".DBHOST.";dbname=".DBNAME,DBUSER,DBPASSE);
    $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_OBJ);
    $db->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND,'SET NAMES utf8');
  }
  catch(PDOException $e)
  {
    die("Error!:".$e->getMessage()."<br/>");
  }
  return $db;
}
//FONCTION POUR LES REQUETE QUERY ET PREPARE
function requette($sel,array $valeur=null)
{
  global $db;
   
  if(!empty($valeur))
  {
    $jo=$db->prepare($sel);
    $jo->execute($valeur);
    $resultat=$jo->rowcount();
    if($resultat==1)
    {
      $resultat=$jo->fetch();
      return $resultat;
    }
    else
    {
      $resultat=$jo->fetchall();
      return $resultat;
    }
  
  }
  else
  {
    $nom=$db->query($sel);
    $result=$nom->fetchall();
    return $result;
    
  }
}
// fonction qui incremente id_client 
function incremente_id($id,$ida) 
{ if(!empty($id))
  {
    $num=substr($id,-4);
    $nom=substr($id,0,-4);
    $numero=intval($num) ;
    for($i=$num;$i<=$num+1;$i++)                                                                                                                         
    {
        $nu= sprintf("%04d",$i);
        $n="$nom$nu";
      }
    return $n;
    }
    else
    {
      return  $ida;
    
    }
}
// fonction pour verifier si user est conneté
function boutton_desactif($variable,$valeur)
{
  if(isset($variable) && isset($valeur) && $variable==$valeur )
  {
    return "enabled";
  }
  else
  {
    return "disabled";
  }
  
}
function boutton_desactif2($variable)
{
  if(!empty($variable) )
  {
    return "enabled";
  }else
  {
    return "disabled";
  }
  
}
function afficher_error($tableau_erreur)
{
  if(!empty($tableau_erreur))
  {
    foreach($tableau_erreur as $x)
    {
      echo $x;
    }
  }
  
}
?>