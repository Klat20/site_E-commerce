<?php require("partials/header.php");
?>
<div class="container mt-5 py-5">

      <div class="row pt-3 ">
      <h1 class=" text-center">Connexion</h1>
        <div class="col-md-8 offset-md-2 shadow-lg p-3 mb-5 bg-body rounded">
        
       

          <form action="" class="p-3" method= "post" >
          <?php   if(!empty($error)){ ?>   
          <div class=" alert alert-danger text-center" role="alert">
          
           <?= afficher_error($error);?>
         
             </div>
             <?php  }?> 
            <div class="row mb-3">
              <label class="col-md-3 from-label" for="id3">E-mail ou speudo:</label>
              <div class="col-md-8">
                <input class="form-control" type="text" name="email" value="" id="id3" placeholder="Entrer votre e-mail ou votre speudonime"  >
              </div>
            </div>

            <div class="row mb-3 ">
              <label class=" col-md-3 from-label" for="id2">Mots de passe:</label>
              <div class="col-md-8">
                <input class="form-control" type="password"name="passwor" value="<?php   ?>" id="id2" placeholder="Entrer mots de passe" >
              </div>
            </div>
            
           

           
            <div class="col-md-8 offset-md-5">
           
            <button class="btn btn-primary" type="submit" name="submit" class="pull-right">Connexion</button>
            </div>
            <div class="offset-5 text-success mt-3">
                <?php  
                if(!empty( $tab_connexion['connect'])){ echo $tab_connexion['connect']; }

                  ?>
               </div>
          </form> 
          </div>
      </div>       
    </div>
  
    <?php
      require("partials/footer.php");
    ?> 
