<?php require("partials/header.php");
?>
<div class="container mt-5 py-5">

      <div class="row pt-3  ">
        
      <div class="col-md-12 jjuste  bg-body rounded m">
     <h3 class="">Entrer la nouvelle quantite desirer</h3>
     </div>
      
        <div class="col-md-8 offset-md-2 shadow-lg p-3 mb-5 bg-body rounded mt-2">
        
          <form action="" class="p-3 " method= "post" >
          <?php   if(!empty($error)){ ?>   
          <div class=" alert alert-danger text-center" role="alert">
          <?= afficher_error($error); ?>
             </div>
             <?php  }?> 
            <div class="row mb-3 ">
              <label class=" col-md-2 from-label" for="id4">NouvellleQuantite:</label>
              <div class="col-md-8">
                <input class="form-control" type="number" name="newquantite" value="" id="id4" placeholder="Entrer la quantite" >
              </div>
            </div>

            <div class="col-md-8 offset-md-5">
            <button class="btn btn-primary  " type="submit"name="submit" class="pull-right">Enregistré</button>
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
