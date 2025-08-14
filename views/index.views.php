<?php 
      require("partials/header.php");
      
    ?> 
   
      
      <img src="image equipement/logoe.png" class=" w-100 h-50" alt="...">
      <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="image equipement/ouverture3.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="image equipement/ouverture1.png" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
   
      <div class="container content1">

<?php 
  foreach($cat as $key) {
    if($key->id_sect=="FB"){
    if(isset($_GET['paged']) && !empty($_GET['paged']))
    {
      $currentPage = (int) strip_tags($_GET['paged']);
    }
    else
    {
        $currentPage = 1;
        
    }

      $page11="SELECT COUNT(*) AS nombre_produit FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?" ;
      $comm=requette($page11,[$key->id_sect]);
      $nb_art=($comm->nombre_produit);
      $parpage=4;
      $pages=ceil($nb_art / $parpage);
      $premier = ($currentPage * $parpage) - $parpage; 
      $page="SELECT * FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?  LIMIT  $premier,$parpage" ;

    $com=requette($page,[$key->id_sect]);
      
  array_push($tab,$key->id_sect);
  
      
 ?>
<div class="row shadow-lg p-3 mt-3 mb-2 bg-body rounded">

 <h1  class=" text-center text-primary"><strong><?=$key->nom_sect ?></strong></h1> 
 <p class="text-center" style="text-align:justify"><?=$key->libelle?></p> 


 <?php 
 
 //FOREACH DE LA REQUETE DES PRODUITS PAR CATEGORIE
 foreach($com as $k) { 
 
 $desactif_reservation=boutton_desactif2($k->stocke,0);?> 
 <div  class="col-sm-3 ">
   <div class="col-sm-12   card h-100 ">
     <img src="<?=$k->image?>" alt="image" class="img-responsive " id="images" >
     <h5 class=" text-center mt-3"><?=$k->nom_equip?></h5>
     <p style="text-align:justify " class=" card-body"><?=$k->description?></p>
     <p style="text-cneter" class=" card-body">stocke:<?=$k->stocke?></p>
            
     <h5  class="offset-2"><?=$k->prix_unitaire?>Fcfa <?php if(!empty($_SESSION['id_user'])){  ?> <a  href="reserver.php?id_user=<?php echo $_SESSION['id_user'] ;?>&nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a> <?php  }else{  ?> <a  href="reserver.php?nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a>  <?php  } ?></h5>            
    </div> 
 </div>
 <?php  } ?>
 <div  class="mt-3 ">
 <nav>
 <?php if(  $_SESSION['user_connecté']=="connected"){ ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&id_secteur=<?= $key->nom_sect?>&paged=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                      $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                      $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                      ?>

                      <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                          <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                          <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                              <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&paged=<?= $page ?>" class="page-link"><?= $page ?></a>
                          </li>
                      <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&paged=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php }else { ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&paged=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                            <?php if(!empty($_SESSION['id_user'])){  ?>
                                <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&paged=<?= $page ?>" class="page-link"><?= $page ?></a>
                                <?php }else{  ?>
                                  <a href="./index.php?nom_secteur=<?= $key->nom_sect?>&paged=<?= $page ?>" class="page-link"><?= $page ?></a>
                                  <?php }  ?>
                              </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&paged=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php } ?>
                </nav>
</div>
</div>
  <?php 
  $_SESSION['id_sect']=$key->id_sect ; } 
} $_SESSION['tab']=$tab ;?>
<?php 
  foreach($cat as $key) {
    if($key->id_sect=="GG"){
    if(isset($_GET['pageds']) && !empty($_GET['pageds']))
    {
      $currentPage = (int) strip_tags($_GET['pageds']);
    }
    else
    {
        $currentPage = 1;
        
    }

      $page11="SELECT COUNT(*) AS nombre_produit FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?" ;
      $comm=requette($page11,[$key->id_sect]);
      $nb_art=($comm->nombre_produit);
      $parpage=4;
      $pages=ceil($nb_art / $parpage);
      $premier = ($currentPage * $parpage) - $parpage; 
      $page="SELECT * FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?  LIMIT  $premier,$parpage" ;

    $com=requette($page,[$key->id_sect]);
      
  array_push($tab,$key->id_sect);
  
      
 ?>
<div class="row shadow-lg p-3 mt-3 mb-2 bg-body rounded">

 <h1  class=" text-center text-primary"><strong><?=$key->nom_sect ?></strong></h1> 
 <p class="text-center" style="text-align:justify"><?=$key->libelle?></p> 


 <?php 
 
 //FOREACH DE LA REQUETE DES PRODUITS PAR CATEGORIE
 foreach($com as $k) { 
 
 $desactif_reservation=boutton_desactif2($k->stocke,0);?> 
 <div  class="col-sm-3 ">
   <div class="col-sm-12   card h-100 ">
     <img src="<?=$k->image?>" alt="image" class="img-responsive " id="images" >
     <h5 class=" text-center mt-3"><?=$k->nom_equip?></h5>
     <p style="text-align:justify " class=" card-body"><?=$k->description?></p>
     <p style="text-cneter" class=" card-body">stocke:<?=$k->stocke?></p>
            
     <h5  class="offset-2"><?=$k->prix_unitaire?>Fcfa <?php if(!empty($_SESSION['id_user'])){  ?> <a  href="reserver.php?id_user=<?php echo $_SESSION['id_user'] ;?>&nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a> <?php  }else{  ?> <a  href="reserver.php?nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a>  <?php  } ?></h5>            
    </div> 
 </div>
 <?php  } ?>
 <div  class="mt-3 ">
 <nav>
 <?php if(  $_SESSION['user_connecté']=="connected"){ ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pageds=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                                <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pageds=<?= $page ?>" class="page-link"><?= $page ?></a>
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pageds=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php }else { ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pageds=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                            <?php if(!empty($_SESSION['id_user'])){  ?>
                              <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pageds=<?= $page ?>" class="page-link"><?= $page ?></a>
                                <?php }else{  ?>
                                  <a href="./index.php?nom_secteur=<?= $key->nom_sect?>&pageds=<?= $page ?>" class="page-link"><?= $page ?></a>
                                  <?php }  ?>
                                
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pageds=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php } ?>
                </nav>
</div>
</div>
  <?php 
  $_SESSION['id_sect']=$key->id_sect ; } 
} $_SESSION['tab']=$tab ;?>
<?php 
  foreach($cat as $key) {
    if($key->id_sect=="BB"){
    if(isset($_GET['pag']) && !empty($_GET['pag']))
    {
      $currentPage = (int) strip_tags($_GET['pag']);
    }
    else
    {
        $currentPage = 1;
        
    }

      $page11="SELECT COUNT(*) AS nombre_produit FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?" ;
      $comm=requette($page11,[$key->id_sect]);
      $nb_art=($comm->nombre_produit);
      $parpage=4;
      $pages=ceil($nb_art / $parpage);
      $premier = ($currentPage * $parpage) - $parpage; 
      $page="SELECT * FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?  LIMIT  $premier,$parpage" ;

    $com=requette($page,[$key->id_sect]);
      
  array_push($tab,$key->id_sect);
  
      
 ?>
<div class="row shadow-lg p-3 mt-3 mb-2 bg-body rounded">

 <h1  class=" text-center text-primary"><strong><?=$key->nom_sect ?></strong></h1> 
 <p class="text-center" style="text-align:justify"><?=$key->libelle?></p> 


 <?php 
 
 //FOREACH DE LA REQUETE DES PRODUITS PAR CATEGORIE
 foreach($com as $k) { 
 
 $desactif_reservation=boutton_desactif2($k->stocke,0);?> 
 <div  class="col-sm-3 ">
   <div class="col-sm-12   card h-100 ">
     <img src="<?=$k->image?>" alt="image" class="img-responsive " id="images" >
     <h5 class=" text-center mt-3"><?=$k->nom_equip?></h5>
     <p style="text-align:justify " class=" card-body"><?=$k->description?></p>
     <p style="text-cneter" class=" card-body">stocke:<?=$k->stocke?></p>
            
     <h5  class="offset-2"><?=$k->prix_unitaire?>Fcfa <?php if(!empty($_SESSION['id_user'])){  ?> <a  href="reserver.php?id_user=<?php echo $_SESSION['id_user'] ;?>&nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a> <?php  }else{  ?> <a  href="reserver.php?nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a>  <?php  } ?></h5>            
    </div> 
 </div>
 <?php  } ?>
 <div  class="mt-3 ">
 <nav>
 <?php if(  $_SESSION['user_connecté']=="connected"){ ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pag=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                                <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pag=<?= $page ?>" class="page-link"><?= $page ?></a>
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pag=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php }else { ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pag=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                            <?php if(!empty($_SESSION['id_user'])){  ?>
                              <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pag=<?= $page ?>" class="page-link"><?= $page ?></a>
                                <?php }else{  ?>
                                  <a href="./index.php?nom_secteur=<?= $key->nom_sect?>&pag=<?= $page ?>" class="page-link"><?= $page ?></a>
                                  <?php }  ?>
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pag=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php } ?>
                </nav>
                </div>
</div>
  <?php 
  $_SESSION['id_sect']=$key->id_sect ; } 
} $_SESSION['tab']=$tab ;?>
<?php 
  foreach($cat as $key) {
    if($key->id_sect=="CF"){
    if(isset($_GET['pagede']) && !empty($_GET['pagede']))
    {
      $currentPage = (int) strip_tags($_GET['pagede']);
    }
    else
    {
        $currentPage = 1;
        
    }

      $page11="SELECT COUNT(*) AS nombre_produit FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?" ;
      $comm=requette($page11,[$key->id_sect]);
      $nb_art=($comm->nombre_produit);
      $parpage=4;
      $pages=ceil($nb_art / $parpage);
      $premier = ($currentPage * $parpage) - $parpage; 
      $page="SELECT * FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?  LIMIT  $premier,$parpage" ;

    $com=requette($page,[$key->id_sect]);
      
  array_push($tab,$key->id_sect);
  
      
 ?>
<div class="row shadow-lg p-3 mt-3 mb-2 bg-body rounded">

 <h1  class=" text-center text-primary"><strong><?=$key->nom_sect ?></strong></h1> 
 <p class="text-center" style="text-align:justify"><?=$key->libelle?></p> 


 <?php 
 
 //FOREACH DE LA REQUETE DES PRODUITS PAR CATEGORIE
 foreach($com as $k) { 
 
 $desactif_reservation=boutton_desactif2($k->stocke,0);?> 
 <div  class="col-sm-3 ">
   <div class="col-sm-12   card h-100 ">
     <img src="<?=$k->image?>" alt="image" class="img-responsive " id="images" >
     <h5 class=" text-center mt-3"><?=$k->nom_equip?></h5>
     <p style="text-align:justify " class=" card-body"><?=$k->description?></p>
     <p style="text-cneter" class=" card-body">stocke:<?=$k->stocke?></p>
            
     <h5  class="offset-2"><?=$k->prix_unitaire?>Fcfa <?php if(!empty($_SESSION['id_user'])){  ?> <a  href="reserver.php?id_user=<?php echo $_SESSION['id_user'] ;?>&nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a> <?php  }else{  ?> <a  href="reserver.php?nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a>  <?php  } ?></h5>            
    </div> 
 </div>
 <?php  } ?>
 <div  class="mt-3 ">
 <nav>
 <?php if(  $_SESSION['user_connecté']=="connected"){ ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagede=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                                <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagede=<?= $page ?>" class="page-link"><?= $page ?></a>
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagede=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php }else { ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pagede=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                            <?php if(!empty($_SESSION['id_user'])){  ?>
                              <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagede=<?= $page ?>" class="page-link"><?= $page ?></a>
                                <?php }else{  ?>
                                  <a href="./index.php?nom_secteur=<?= $key->nom_sect?>&pagede=<?= $page ?>" class="page-link"><?= $page ?></a>
                                  <?php }  ?>
                                
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pagede=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php } ?>
                </nav>
                </div>
</div>
  <?php 
  $_SESSION['id_sect']=$key->id_sect ; } 
} $_SESSION['tab']=$tab ;?>
<?php 
  foreach($cat as $key) {
    if($key->id_sect=="CB"){
    if(isset($_GET['pagedse']) && !empty($_GET['pagedse']))
    {
      $currentPage = (int) strip_tags($_GET['pagedse']);
    }
    else
    {
        $currentPage = 1;
        
    }

      $page11="SELECT COUNT(*) AS nombre_produit FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?" ;
      $comm=requette($page11,[$key->id_sect]);
      $nb_art=($comm->nombre_produit);
      $parpage=4;
      $pages=ceil($nb_art / $parpage);
      $premier = ($currentPage * $parpage) - $parpage; 
      $page="SELECT * FROM equipement inner join secteur on equipement.id_sect=secteur.id_sect  WHERE secteur.id_sect=?  LIMIT  $premier,$parpage" ;

    $com=requette($page,[$key->id_sect]);
      
  array_push($tab,$key->id_sect);
  
      
 ?>
<div class="row shadow-lg p-3 mt-3 mb-2 bg-body rounded">

 <h1  class=" text-center text-primary"><strong><?=$key->nom_sect ?></strong></h1> 
 <p class="text-center" style="text-align:justify"><?=$key->libelle?></p> 


 <?php 
 
 //FOREACH DE LA REQUETE DES PRODUITS PAR CATEGORIE
 foreach($com as $k) { 
 
 $desactif_reservation=boutton_desactif2($k->stocke,0);?> 
 <div  class="col-sm-3 ">
   <div class="col-sm-12   card h-100 ">
     <img src="<?=$k->image?>" alt="image" class="img-responsive " id="images" >
     <h5 class=" text-center mt-3"><?=$k->nom_equip?></h5>
     <p style="text-align:justify " class=" card-body"><?=$k->description?></p>
     <p style="text-cneter" class=" card-body">stocke:<?=$k->stocke?></p>
            
     <h5  class="offset-2"><?=$k->prix_unitaire?>Fcfa <?php if(!empty($_SESSION['id_user'])){  ?> <a  href="reserver.php?id_user=<?php echo $_SESSION['id_user'] ;?>&nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a> <?php  }else{  ?> <a  href="reserver.php?nom_secteur=<?= $key->nom_sect?>&id=<?=$k->id_equip?>"  class=" btn btn-primary btn-md <?=$boutton;?> "> <strong > Reservez</strong></a>  <?php  } ?></h5>           
    </div> 
 </div>
 <?php  } ?>
 <div  class="mt-3 ">
 <nav
 
 ><?php if(  $_SESSION['user_connecté']=="connected"){ ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagedse=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                                <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagedse=<?= $page ?>" class="page-link"><?= $page ?></a>
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagedse=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php }else { ?>
                    <ul class="pagination">
                        <!-- Lien vers la page précédente (désactivé si on se trouve sur la 1ère page) -->
                        <li class="page-item <?= ($currentPage == 1) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pagedse=<?= $currentPage - 1 ?>" class="page-link">Précédente</a>
                        </li>
                        <?php
                        $startPage = max(1, $currentPage - 1); // Calcul du début de la plage de pages
                        $endPage = min($startPage + 2, $pages); // Calcul de la fin de la plage de pages
                        ?>

                        <?php for($page = $startPage; $page <= $endPage; $page++): ?>
                            <!-- Lien vers chacune des pages (activé si on se trouve sur la page correspondante) -->
                            <li class="page-item <?= ($currentPage == $page) ? "active" : "" ?>">
                            <?php if(!empty($_SESSION['id_user'])){  ?>
                              <a href="./index.php?id_user=<?=$_SESSION['id_user']?>&nom_secteur=<?= $key->nom_sect?>&pagedse=<?= $page ?>" class="page-link"><?= $page ?></a>
                                <?php }else{  ?>
                                  <a href="./index.php?nom_secteur=<?= $key->nom_sect?>&pagedse=<?= $page ?>" class="page-link"><?= $page ?></a>
                                  <?php }  ?>
                                
                            </li>
                        <?php endfor ?>
                          <!-- Lien vers la page suivante (désactivé si on se trouve sur la dernière page) -->
                          <li class="page-item <?= ($currentPage == $pages) ? "disabled" : "" ?>">
                            <a href="./?index.php&nom_secteur=<?= $key->nom_sect?>&pagedse=<?= $currentPage + 1 ?>" class="page-link">Suivante</a>
                        </li>
                    </ul>
                    <?php } ?>
                </nav>
                </div>
</div>
  <?php 
  $_SESSION['id_sect']=$key->id_sect ; } 
} $_SESSION['tab']=$tab ;?>
 </div>
<?php
  require("partials/footer.php");
?> 





















       