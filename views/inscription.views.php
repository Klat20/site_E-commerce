<?php require("partials/header.php");
?>
<div class="container mt-5 py-5">
      <div class="row pt-3 ">
      <h1 class=" text-center">INSCRIPTION</h1>
        <div class="col-md-8 offset-md-2 shadow-lg p-3 mb-5 bg-body rounded">

       

          <form action="" class="p-3" method= "post" >
          <?php   if(!empty($error)){ ?>   
          <div class=" alert alert-danger text-center" role="alert">
          
           <?= afficher_error($error);?>
         
             </div>
             <?php  }?> 

            <div class="row mb-3" >
            <label for="id1" class="col-md-3 from-label">Nom:</label>
              <div class="col-md-8" >
                <input class="form-control " type="text" name="Nom" id="id1" value="" placeholder="Entrer votre nom" >
             
              </div>  
            </div>

            <div class="row mb-3" >
            <label for="id1" class="col-md-3 from-label">Prenom:</label>
              <div class="col-md-8" >
                <input class="form-control " type="text" name="prenom" id="id1" value="" placeholder="Entrer votre prenom" >
                
              </div>  
            </div>

            <div class="row mb-3">
              <label class="col-md-3 from-label" for="id3">E-mail:</label>
              <div class="col-md-8">
                <input class="form-control" type="email" name="email" value="" id="id3" placeholder="Entrer votre e-mail"  >
                </div> 
            </div>

            <div class="row mb-3 ">
              <label class=" col-md-3 from-label" for="id2">Password:</label>
              <div class="col-md-8">
                <input class="form-control" type="password"name="passwor" value="" id="id2" placeholder="Entrer votre mots de passe" >
                </div>
            </div>

            <div class="row mb-3 ">
              <label class=" col-md-3 from-label" for="id33">Confirmer password:</label>
              <div class="col-md-8">
                <input class="form-control" type="password"name="passwor_confirmer" value="" id="id33" placeholder="confirmer votre password" >
                </div>
            </div>
            
            <div class="row mb-3 ">
              <label class=" col-md-3 from-label" for="id2">Tel:</label>
              <div class="col-md-8">
                <input class="form-control" type="text"name="numero" value="" id="id2" placeholder="Entrer votre numero" >
                </div>
            </div>

            <div class="row mb-3" >
            <label for="id15" class="col-md-3 from-label">Pseudo:</label>
              <div class="col-md-8" >
                <input class="form-control " type="text" name="pseudo" id="id15" value="" placeholder="Entrer votre pseudonime" >
              </div>  
            </div>
           
            <div class="col-md-8 offset-md-5">
            <button class="btn btn-primary  " type="submit"name="submit" class="pull-right">Validez</button>
           

            </div>
            <div class="offset-5 text-success mt-2">
            <?php if (isset($_POST['submit']) && empty($error))
              {
                echo'inscription reusiit';
             }  ?>
             </div>
          </form> 
          </div>
      </div>       
    </div>
    </div>
<?php
      require("partials/footer.php");
    ?> 