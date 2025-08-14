<?php require("partials/header.php");
?>
<div class="container mt-5 py-5">

      <div class="row nex  ">
     
      <div class="col-md-5  ">
      <img src="<?=$execut_requette_produit->image?>" alt="image" class="img-responsive " id="imge" >
      <img src="<?=$execut_requette_produit->image?>" alt="image" class="img-responsive  " id="imge" >
      
      </div>
      <div class="col-md-3 card h-100">
      <h1 class=" text-center"><?=$execut_requette_produit->nom_equip?></h1>
      <p class="  mt-4 " style="text-align:justify "> <?=$execut_requette_produit->description?></p>
      <h3 class="  mt-4 text-center"> <?=$execut_requette_produit->prix_unitaire?>Fcfa</h3>
      </div>
        <div class="col-md-8 offset-md-2 shadow-lg p-3 mb-5 bg-body rounded mt-2">
        
          <form action="" class="p-3 " method= "post" >
          <?php   if(!empty($error)){ ?>   
          <div class=" alert alert-danger text-center" role="alert">
          <?= afficher_error($error); ?>
             </div>
             <?php  }?> 
            <div class="row mb-3 ">
              <label class=" col-md-2 from-label" for="id4">Quantite:</label>
              <div class="col-md-8">
                <input class="form-control" type="number" name="quantite" value="" id="id4" placeholder="Entrer la quantite" >
              </div>
            </div>

            <div class="col-md-8 offset-md-5">
            <button class="btn btn-primary  " type="submit"name="submit" class="pull-right">Validez</button>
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
    </div>
  
    <?php
      require("partials/footer.php");
    ?> 
