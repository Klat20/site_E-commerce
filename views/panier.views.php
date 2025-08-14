<?php 
require("partials/header.php");
?>
<div class="container mt-5 py-5">
<h1 class="offset-5 display-1"><strong>Panier</strong>  </h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">Image</th>
      <th scope="col">Nom_equipement</th>
      <th scope="col">Quantité</th>
      <th scope="col">Prix</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <?php if(!empty($execut_panier->id_equip)){?>
    <tbody>
    <tr>
      <th ><img src="<?=$execut_panier->image?>" alt="image" class="img-responsive " width="100" height="50"  ></th>
      <td><?=$execut_panier->nom_equip?></td>
      <td><?=$execut_panier->quantite?></td>
      <td><?=$execut_panier->prix_unitaire?></td>
      <td><a href="supprimer.php?id=<?=$execut_panier->id_equip?>"><button class="btn btn-danger btn-xs user-delete"  data-title="Delete" data-toggle="modal" data-target="#delete" ><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-cart-x" viewBox="0 0 16 16">
  <path d="M7.354 5.646a.5.5 0 1 0-.708.708L7.793 7.5 6.646 8.646a.5.5 0 1 0 .708.708L8.5 8.207l1.146 1.147a.5.5 0 0 0 .708-.708L9.207 7.5l1.147-1.146a.5.5 0 0 0-.708-.708L8.5 6.793 7.354 5.646z"/>
  <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
</svg></span></button></a> 
<a href="modifierquant.php?id_user=<?=$_SESSION['id_user']?>&id=<?=$execut_panier->id_equip?>" title="Delete"><button class="btn btn-warning btn-xs user-delete"  data-title="Delete" data-toggle="modal" data-target="#delete" ><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
  <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
</svg></span></button> </a></td>
    </tr>
    
  </tbody>

    <?php }
    else{ ?>
    <?php foreach($execut_panier as $pan){ ?>
  <tbody>
    <tr>
      <th ><img src="<?=$pan->image?>" alt="image" class="img-responsive " width="100" height="50"  ></th>
      <td><?=$pan->nom_equip?></td>
      <td><?=$pan->quantite?></td>
      <td><?=$pan->prix_unitaire?></td>
      <td><a href="supprimer.php?id=<?=$pan->id_equip?>" title="Delete"><button class="btn btn-danger btn-xs user-delete"  data-title="Delete" data-toggle="modal" data-target="#delete" ><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-cart-x" viewBox="0 0 16 16">
  <path d="M7.354 5.646a.5.5 0 1 0-.708.708L7.793 7.5 6.646 8.646a.5.5 0 1 0 .708.708L8.5 8.207l1.146 1.147a.5.5 0 0 0 .708-.708L9.207 7.5l1.147-1.146a.5.5 0 0 0-.708-.708L8.5 6.793 7.354 5.646z"/>
  <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
</svg></span></button> </a> 
<a href="modifierquant.php?id_user=<?=$_SESSION['id_user']?>&id=<?=$pan->id_equip?>" title="Delete"><button class="btn btn-warning btn-xs user-delete"  data-title="Delete" data-toggle="modal" data-target="#delete" ><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
  <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
</svg></span></button> </a></td>

    </tr>
    
  </tbody>
 
  <?php }?>
  <?php }?>
</table>
<a  href="payer.php?id_user=<?=$_SESSION['id_user']?>"  class="offset-5 btn btn-primary btn-lg <?= boutton_desactif2($execut_panier)?> "> <strong > Payer</strong></a>
</div> 
<?php
      require("partials/footer.php");
    ?> 