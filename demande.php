<?php include("menu.php") ?>
<?php
$bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8", "root", "");
$request_demande = $bdd->prepare('SELECT * FROM demande  where statut = ? ');
$request_demande->execute(array(1));
                $count = 0;
                while ($info_demande = $request_demande->fetch()) {
                     $count = $count +1;
                }

$notif=0;
if (isset($_GET['annulation'])) {
    $sup = htmlspecialchars($_GET['annulation']);
    $annulation = $bdd->prepare('UPDATE demande set statut=? where id= ?');
    $annulation->execute(array(2, $sup));
    $notif=1;
}

if (isset($_GET['validation'])) {
    $validation = htmlspecialchars($_GET['validation']);

            $found_demande = $bdd->prepare('SELECT * FROM demande where id= ? ');
            $found_demande->execute(array($validation));
            $dmd= $found_demande->fetch();

               
            $request_det_user = $bdd->prepare('SELECT * FROM user where id= ? '); 
            $request_det_user->execute(array($dmd['id_compte']));
            $det_dep=$request_det_user->fetch();

            
             $interupteur=0;
            //verification cartouche 1
            $det_cartouche1=$bdd->prepare('SELECT * FROM cartouche where id=? ');
            $det_cartouche1->execute(array($dmd['id_car1']));
          
            while($det_car1=$det_cartouche1->fetch()){
             
                if($det_car1['stock'] >= $dmd['qt_car1']){
                    $notif=3;
                    $interupteur=1;
                    
                }else{
                    $notif=2;
                    $msg="la cartouche ".$det_car1['ref1']." ".$det_car1['couleur']." est en rupture de stock";
                    $interupteur=0;
                }
            }

             //verification cartouche 2
             if($interupteur==1){
                    $det_cartouche2=$bdd->prepare('SELECT * FROM cartouche where id=? ');
                    $det_cartouche2->execute(array($dmd['id_car2']));
                
                    while($det_car2=$det_cartouche2->fetch()){
                    
                        if($det_car2['stock'] >= $dmd['qt_car2']){
                            $notif=3;
                            $interupteur=1;
                        }else{
                            $notif=2;
                            $msg="la cartouche ".$det_car2['ref1']." ".$det_car2['couleur']." est en rupture de stock";
                            $interupteur=0;
                        }
                    }
                }
              //verification cartouche 3
              if($interupteur==1){
                    $det_cartouche3=$bdd->prepare('SELECT * FROM cartouche where id=? ');
                    $det_cartouche3->execute(array($dmd['id_car3']));
                    
                    while($det_car3=$det_cartouche3->fetch()){
                    
                        if($det_car3['stock'] >= $dmd['qt_car3']){
                            $notif=3;
                            $interupteur=1;
                            
                        }else{
                            $notif=2;
                            $msg="la cartouche ".$det_car3['ref1']." ".$det_car3['couleur']." est en rupture de stock";
                            $interupteur=0;
                        }
                    }
                }

                //verification cartouche 4
                if($interupteur==1){
                        $det_cartouche4=$bdd->prepare('SELECT * FROM cartouche where id=? ');
                        $det_cartouche4->execute(array($dmd['id_car4']));
                    
                        while($det_car4=$det_cartouche4->fetch()){
                        
                            if($det_car4['stock'] >= $dmd['qt_car4']){
                                $notif=3;
                                $interupteur=1;
                                
                            }else{
                                $notif=2;
                                $msg="la cartouche ".$det_car4['ref1']." ".$det_car4['couleur']." est en rupture de stock";
                                $interupteur=0;
                            }
                        }
                    }
              
                    if($interupteur == 1){
                            $update_stock1 = $bdd->prepare('UPDATE cartouche set stock = stock-? where id= ?');
                            $update_stock1->execute(array( $dmd['qt_car1'], $dmd['id_car1']));

                            $update_stock2 = $bdd->prepare('UPDATE cartouche set stock = stock-? where id= ?');
                            $update_stock2->execute(array($dmd['qt_car2'] , $dmd['id_car2']));

                            $update_stock3 = $bdd->prepare('UPDATE cartouche set stock = stock-? where id= ?');
                            $update_stock3->execute(array(  $dmd['qt_car3'],$dmd['id_car3']));

                            $update_stock4 = $bdd->prepare('UPDATE cartouche set stock = stock-? where id= ?');
                            $update_stock4->execute(array( $dmd['qt_car4'] ,$dmd['id_car4']));

                            if( $dmd['qt_car1'] > 0){
                                $sav_out= $bdd->prepare('INSERT INTO sortie (direction , id_produit , receveur , nombre ) VALUES (? , ?, ?,?)');
                                $sav_out->execute(array($det_dep['direction'], $dmd['id_car1'] , $dmd['nom'] , $dmd['qt_car1']));
                            }
                            if( $dmd['qt_car2'] > 0){
                                $sav_out= $bdd->prepare('INSERT INTO sortie (direction , id_produit , receveur , nombre ) VALUES (? , ?, ?,?)');
                                $sav_out->execute(array($det_dep['direction'], $dmd['id_car2'] , $dmd['nom'] , $dmd['qt_car2']));
                            }
                            if( $dmd['qt_car3'] > 0){
                                $sav_out= $bdd->prepare('INSERT INTO sortie (direction , id_produit , receveur , nombre ) VALUES (? , ?, ?,?)');
                                $sav_out->execute(array($det_dep['direction'], $dmd['id_car3'] , $dmd['nom'] , $dmd['qt_car3']));
                            }
                            if( $dmd['qt_car4'] > 0){
                                $sav_out= $bdd->prepare('INSERT INTO sortie (direction , id_produit , receveur , nombre ) VALUES (? , ?, ?,?)');
                                $sav_out->execute(array($det_dep['direction'], $dmd['id_car4'] , $dmd['nom'] , $dmd['qt_car4']));
                            }

                            $validation_req = $bdd->prepare('UPDATE demande set statut=? where id= ?');
                            $validation_req->execute(array(3, $validation));
 

                        }


}

if (isset($_POST['imprimante'])) {
    $impri = htmlspecialchars($_POST['imprimante']);
    $set_imprimante = $bdd->prepare('UPDATE user SET imprimante =? WHERE id = ?');
    $set_imprimante->execute(array($impri, $_SESSION['id']));
    $error = "Votre imprimante a bien été mise à jour";
}



$request = $bdd->prepare('SELECT * FROM user where id= ? ');
$request->execute(array($_SESSION['id']));
$use = $request->fetch();


?>
<!DOCTYPE html>
<html>

<head>
    
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <script src="js/vue.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="icon"  href="img/stock-market-analysis.png" />


</head>


<body style="overflow:hidden">

         <?php if ($notif == 1 ){?>
                <div class="notif flex">
                    La demande a bien été rejeté <i class="fa fa-check-circle" style="margin-left:5px" aria-hidden="true"></i>
                </div>
           <?php }elseif($notif == 3 ){?>
                <div class="notif flex">
                    La demande a bien été validé <i class="fa fa-check-circle" style="margin-left:5px" aria-hidden="true"></i>
                </div>
            <?php }elseif($notif == 2 ){  ?>
                <div   id="notif2" onclick="hidd_2()">
                    <div class="flex" >
                    Cette opération ne peut pas s'éffectuer car <?=$msg?> <i class="fa fa-exclamation" style="margin-left:5px" aria-hidden="true"></i><button class="btn btn-danger" onclick="hidd_2()">OK</button>

                    </div>
            </div>

            <?php  } ?>
    <div class="flex" style="padding-top:5px;padding-bottom:;animation:notif2 1s both;margin-bottom:0px">
                
               <?php if($count > 0){ ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert" style="width:98%">
                        <strong></strong>Vous avez <?=$count ?>nouvelle(s) demande(s) en attente !
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                           
                        </button>
                    </div>
                <?php }else{ ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="width:98%">
                        <strong></strong>Vous n'avez aucune demande en attente ! 
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                           
                        </button>
                    </div>
                <?php } ?>

    </div>
            <div class="flex-bx">
        <div style="width:98%;margin-left:;overflow:hidden;padding-top:0px;margin-top:0px;
                box-shadow:1px 1px 15px rgb(200,200,250);background:white">
            
            <div class="row entete-liste  bg-dark" style="margin:0px;overflow-y:scroll;font-family:georgia, Brush Script Std, cursive;font-size:16px;height:40px;color:white;font-weight:700">
                <div class="col-md-2 flex-bx">DATE</div>
                <div class="col-md-2 flex-bx">NOM & DIRECTION</div>
                <div class="col-md-3 flex-bx">IMPRIMANTE</div>
                <div class="col-md-3 flex-bx"> CARTOUCHE(S)</div>
                <div class="col-md-1  flex-bx">STATUT</div>
                <div class="col-md-1 flex-bx">ACTION </div>
            </div>
            <div style="overflow-y:scroll;overflow-x:hidden;max-height:calc(100vh - 180px );">
                <?php $request_demande = $bdd->query('SELECT * FROM demande  order by id DESC  ');
                while ($info_demande = $request_demande->fetch()) {
                   
                    $request_user = $bdd->prepare('SELECT * FROM user where id= ? ');
                    $request_user->execute(array($info_demande['id_compte']));
                    $dep=$request_user->fetch();


                    $request_identify_printer = $bdd->prepare('SELECT * FROM imprimante where id= ? ');
                    $request_identify_printer->execute(array($info_demande['id_imprimante']));
                    $det_printer = $request_identify_printer->fetch();

                    $printer = $det_printer['ref'];

                    $request_identify_car = $bdd->prepare('SELECT * FROM cartouche where id= ? or id= ? or id= ? or id= ?   ');
                    $request_identify_car->execute(array($info_demande['id_car1'], $info_demande['id_car2'], $info_demande['id_car3'], $info_demande['id_car4']));

                ?>

                    <div class="row laliste">
                
                        <div class="col-md-2  flex-bx"><?=strftime('%d-%m-%Y',strtotime($info_demande['date_demande'] ))?></div>
                        <div class="col-md-2 flex-bx"> <?= $info_demande['nom'] ?>(<?= $dep['direction'] ?>)</div>
                        <div class="col-md-3 "> <?= $det_printer['ref'] ?></div>
                        <div class="col-md-3">
                            <?php while ($det = $request_identify_car->fetch()) {
                                echo $det['ref1'] . $det['couleur'] . ' (1)';
                            }
                            ?>
                        </div>
                        <div class="col-md-1 flex-bx"><?php
                                                        if ($info_demande['statut'] == 1) { ?>
                                <div class="txt-warning flex-bx" style="padding:3px; width:100%;border-radius:5px;font-size:14px;border:none;color:red">En attente </div>
                            <?php } elseif ($info_demande['statut'] == 2) { ?>
                                <div class="bg-danger flex-bx" style="padding:3px;color:white;border:none; width:100%;border-radius:5px;font-size:14px">Annulé </div>
                            <?php } elseif ($info_demande['statut'] == 3) { ?>
                                <div class="bg-success flex-bx" style="padding:3px;color:white;border:none; width:100%;border-radius:5px;font-size:14px">Validé </div>
                            <?php  }

                            ?>
                        </div>
                        <div class="col-md-1 flex-bx">
                            <?php if ($info_demande['statut'] == 1) {  ?>
                                <button class="btn btn-danger" diseble style="margin:3px" onclick="location.href='demande.php?annulation=<?= $info_demande['id'] ?>'" ><i class="fa fa-times" aria-hidden="true"></i></button>
                                <button class="btn btn-success" style="margin:3px" onclick="location.href='demande.php?validation=<?= $info_demande['id'] ?>'"><i class="fa fa-check" aria-hidden="true"></i></button>

                            <?php  } else { ?>
                               -
                            <?php } ?>
                        </div>
                    </div>

                <?php } ?>
            </div>

        </div>




    </div>
    </div>
</body>

</html>

<style>
    #demande {
        font-weight: 700;
        color:rgb(223, 116, 116)
    }

    body {
        overflow-x: hidden;
    }

    .page {
        width: 100vw;
        padding-bottom: 100px
    }

    .flex-bx {
        display: flex;
        align-items: center;
        justify-content: center
    }



    .formulaire {
        width: 80vw;
        font-family: georgia, Brush Script Std, cursive;
        box-shadow: 1px 1px 25px rgba(100, 100, 100, .2);
        padding: 50px;
        background-color: white;
    }

    .col-md-6 {
        padding: 0px
    }

    .laliste {
        width: ;
        min-height: 40px;
        margin:0;padding: 0;min-height:50px;
    }

    .laliste div {
        border-bottom: solid 1px rgba(100, 100, 100, .3);
        font-weight: 600;
        border-right: solid 1px rgb(230, 230, 230);
        font-weight: 500;
        color: rgba(20, 20, 70, .8);
        animation: aff 1s both;
        width: 100%;;
        
    }

    .entete_for_liste div {
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 800;
        font-size: 16px;
        width:100%
    }



    .entete-liste div {
        border-right: solid 1px rgb(230, 230, 230);
        line-height: 40px;
        border-right: solid 1px rgb(230, 230, 230);
        border-top: solid 1px rgb(230, 230, 230);
        border-bottom: solid 1px rgb(230, 230, 230);
        font-weight: bold;
        padding: 0px;
        color: white
    }
    
.notif{
  background:white;
  width:400px;
  height:48px;
  position:fixed;
  border-radius:5px;
  top:0;
  left:0;
  font-weight:600;
  animation: notif 5s both;
  color:green ;
}
#notif2{
    position:fixed;
    z-index: 100000;
    background:rgba(0,0,0,.4);
    height:100vh;
    padding:0
}
#notif2 div{
 
  background:white;
  width:100vw;
  height:78px;
  top:0;
  left:0;
  font-weight:600;
  animation: notif2 1s both;
  color:rgb(220,50,50) ;
 
}
.det{
  font-size:20px
}

@keyframes notif {
  0% {
      transform: translatey(-100px);
      opacity: 0;
  }

  20% {
      transform: translatey(0px);
      opacity: 1000;
  }

  60% {
      transform: translatey(0px)
  }

  100% {
      transform: translatey(-100px)
  
  }

}

@keyframes notif2 {
  0% {
      transform: translatey(-20px);
      opacity: 0;
  }

  100% {
      transform: translatey(0px);
      opacity: 1000;
  }

}

</style>
<script>

function hidd_2() {
  var div = document.getElementById("notif2");
    div.style.display = "none";
  
}

    </script> 
