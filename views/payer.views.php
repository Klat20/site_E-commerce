<?php 
require("partials/header.php");
?>
<div class="container mb-5 mt-5 p-3 ">
<h1 class="display-h1 offset-5">Facture</h1>
<ul class="list-group list-group-horizontal">
  <li class="list-group-item w-25 text-center"> <strong>Equipements</strong> </li>
  <li class="list-group-item w-25 text-center"><strong>Quantites</strong></li>
  <li class="list-group-item w-25 text-center"><strong>Prix_unitaire en Fcfa</strong></li>
  <li class="list-group-item w-25 text-center"><strong>Prix_total en Fcfa</strong></li>
</ul>
<?php if(!empty($execut_payer->quantite)) { 
    $prix_total=$execut_payer->prix_unitaire * $execut_payer->quantite;
    $mont= $mont+$prix_total; ?>
<ul class="list-group list-group-horizontal-sm fflex">
  <li class="list-group-item w-25 text-center"><?= $execut_payer->nom_equip ?></li>
  <li class="list-group-item w-25 text-center"><?=$execut_payer->quantite?></li>
  <li class="list-group-item w-25 text-center"><?=$execut_payer->prix_unitaire?></li>
  <li class="list-group-item w-25 text-center"><?=$prix_total?></li>
</ul>
<ul class="list-group list-group-horizontal-md">
<li class="list-group-item w-100 text-center"> <strong> la somme total a payer est de:<?=$mont?>Fcfa</strong></li>
</ul>
<?php  }else { 
    foreach($execut_payer as $paie) {
        $prix_total=$paie->prix_unitaire * $paie->quantite;    ?>
<ul class="list-group list-group-horizontal-md fflex">
  <li class="list-group-item w-25 text-center"><?= $paie->nom_equip ?></li>
  <li class="list-group-item w-25 text-center"><?=$paie->quantite?></li>
  <li class="list-group-item w-25 text-center"><?=$paie->prix_unitaire?></li>
  <li class="list-group-item w-25 text-center"><?=$prix_total?></li>
</ul>


<?php  $mont= $mont+$prix_total;}?>
<ul class="list-group list-group-horizontal-md">
<li class="list-group-item w-100 text-center"> <strong> la somme total a payer est de: <?=$mont?>Fcfa</strong></li>
</ul>
<?php }
if (isset($_POST['submit']))  
{ 
 if($Montant!=$mont && empty($error) )
 {
   $error['quantite1']= ' le somme total de vos achat est ' .$mont.'Fcfa </br>';
 }  } 
 
 ?>
 
<div class="col-md-8 offset-md-2 mt-3   bg-body rounded ">
<form action="" class="" method= "post" >
          <?php   if(!empty($error)){ ?>   
          <div class=" alert alert-danger text-center" role="alert">
          <?= afficher_error($error); ?>
             </div>
             <?php  }?> 
             <div class="row mb-2 ">
              <label class=" col-md-2 from-label" for="id3"> Entre le numero :</label>
              <div class="col-md-8">
                <input class="form-control" type="number" name="numero" value="" id="id3" placeholder="Orange ou MTN" >
              </div>
            </div>
            <div class="row mb-2 ">
              <label class=" col-md-2 from-label" for="id4"> Montant :</label>
              <div class="col-md-8">
                <input class="form-control" type="number" name="Montant" value="" id="id4" placeholder="Entrer le montan a payer" >
              </div>
            </div>

            <div class="col-md-8 offset-md-5">
            <button class="btn btn-primary  " type="submit"name="submit" class="pull-right">Confirmer</button>
            </div>
            <div class="offset-4 text-success">    
              <?php   
              if(!empty($valide) )
              {
                echo $valide['enregistre'];
              }      
                       ?>
                         </div>
          </form> 
</div>
</div>
<?php
      require("partials/footer.php");
    ?> 