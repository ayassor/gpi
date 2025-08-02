<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 


if(isset($_POST['max'])){
    $tp=htmlspecialchars($_POST['type_cartouche']);
    $qt=htmlspecialchars($_POST['max']);
}else{
  $tp=0;$qt=0;
}


if(isset($_POST['supr'])){
    $supr=htmlspecialchars($_POST['supr']);
    $sup=$bdd->prepare('UPDATE bons SET statut =? where id=?');
    $sup->execute(array(1,$supr));

    header('location: bons.php?notif=1');

}

$aff=0;$notif=0;
if(isset($_POST['max'])){
    $marque=htmlspecialchars($_POST['max']);
    $aff=1;
}elseif(isset($_GET['notif'])){
    $notif=1;

}

if(isset($_POST['id_element'])){

    $nb=htmlspecialchars($_POST['nb'] );


    $get_last_id=$bdd->query('SELECT * FROM bons order by id DESC LIMIT 1 ');
    $get_id=$get_last_id->fetch();
    $last_id=$get_id['id'];

    $count=0;$qtt_total=0;

    while($count < $nb) {
            $id_element=htmlspecialchars($_POST['id_element'][$count] );
            $qtt=htmlspecialchars($_POST['qtt'][$count] );
            $qtt_total=$qtt_total + $qtt;

            $req_element= $bdd->prepare('INSERT INTO bons_element ( id_produit , id_bons , qtt) VALUES (? ,? , ?)');
            $req_element->execute(array($id_element,$last_id+1,$qtt));

            $count=$count + 1;

    }       

            $next_id=$last_id+1;
            $nouveau_bon=$bdd->prepare('INSERT INTO bons (serie , quantite_articles) VALUES (? , ?) ');
            $nouveau_bon->execute(array("BC_".$next_id+1, $qtt_total ));
            $notif=2;

    
};


?>
<!DOCTYPE html>
<html>

    <head>
    <link rel="icon"  href="img/stock-market-analysis.png" />
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <script src="js/vue.js"></script>
        <script src="js/jquery.min.js"></script>
        <script src="bootstrap/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" >
        <link rel="stylesheet" href="css/bons.css">
     

    </head>  
                
    <body style="overflow:hidden"> 
        <?php include("menu.php")?>



        <?php if ($notif == 2 ){?>
                <div class="notif flex">
                    Le bon a bien été creé <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>
            <?php }elseif($notif == 1 ){  ?>
                <div class="notif flex">
                    La suppression a été éffectué avec success <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>

            <?php  } ?>
        

    <div id="app">


            <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Suppression du bon</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST">
      <div class="modal-body">
           voulez-vous réelement supprimer ce bon?
           <input type="hidden" name="supr" v-bind:value="sup_id[sup_id.length - 1]">
     
      </div>
      <div class="modal-footer">
    <input style="float:right;margin-top:25px" type="submit"  class="btn btn-danger" value="oui" >
     </div> 
      </div></form>
    </div>
  </div>
 

    

                <?php include("bons_assets/tbl1.php") ?>


                <?php include("bons_assets/nouveau_bon_etape1.php") ?>

                <?php include("bons_assets/nouveau_bon_etape2.php") ?>


                <?php include("bons_assets/nouveau_bon_etape3.php") ?>
  
 

     </div>

          <?php include("moteur_vue/moteur_bon.php");  ?>
<style>
    .liste_element div{
       border:solid 1px black;     
    }
 
.btn-sup{
    font-weight:600;
    color:rgb(100,70,70);
    font-size:18px;
    cursor:pointer;
    width:50%;

 
}
.btn-sup i {
  color: gray;
}
.btn-sup:hover i{
    
     transition:.1s;
     color:black;
    font-size:20px
}
.moov-enter-active, .moov-leave-active {

  transition: opacity .5s;
}
.moov-enter, .moov-leave-active{
  opacity :0;
  transform:translateY(5px)
}
</style>
</html>