<?php session_start();
$bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8", "root", "");

if (isset($_GET['sup'])) {
   $sup= htmlspecialchars($_GET['sup']);
   $annulation= $bdd->prepare('UPDATE demande set statut=? where id= ?');
   $annulation->execute(array(2, $sup));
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
if ($use) {
    $nom = $use['utilisateur'];
    $direction = $use['direction'];
    $user_imprimante = $use['imprimante'];

    $request2 = $bdd->prepare('SELECT * FROM imprimante where id= ? ');
    $request2->execute(array($use['imprimante']));
    $imp = $request2->fetch();

    $imprimante = $imp['ref'];
    $cartouche = "";
    $request3 = $bdd->prepare('SELECT * FROM cartouche where id= ? or id= ? or id= ? or id= ?   ');
    $request3->execute(array($imp['car1'], $imp['car2'], $imp['car3'], $imp['car4']));
}


$car1=0;
$qtt1=0;
$car2=0;
$qtt2=0;
$car3=0;
$qtt3=0;
$car4=0;
$qtt4=0;


if (isset($_POST['car'][0])) {
    $qtt1 = htmlspecialchars($_POST['qtt'][0]);
    $car1 = htmlspecialchars($_POST['car'][0]);
}

if (isset($_POST['car'][1])){
    $qtt2 = htmlspecialchars($_POST['qtt'][1]);
    $car2 = htmlspecialchars($_POST['car'][1]);
}

if (isset($_POST['car'][2])){
    $qtt3 = htmlspecialchars($_POST['qtt'][2]);
    $car3 = htmlspecialchars($_POST['car'][2]);
}

if (isset($_POST['car'][3])){
    $qtt4 = htmlspecialchars($_POST['qtt'][3]);
    $car4 = htmlspecialchars($_POST['car'][3]);
}

if (isset($_POST['imp'])){
        $imp = htmlspecialchars($_POST['imp']);
        $push_demande= $bdd->prepare('INSERT INTO demande (id_compte, nom , id_imprimante , id_car1 ,qt_car1 , id_car2 ,qt_car2 , id_car3 ,qt_car3 , id_car4, qt_car4) VALUES (? ,? , ?, ? ,? , ? , ? , ? , ? , ? , ?)');
        $push_demande->execute(array($_SESSION['id'] ,$nom , $imp , $car1 ,$qtt1 , $car2 ,$qtt2 , $car3 ,$qtt3 , $car4, $qtt4  ));
}

?>  
<!DOCTYPE html>
<html>

<head>
<link rel="icon"  href="img/stock-market-analysis.png" />
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <script src="js/vue.js"></script>
    <script src="js/jquery.min.js"></script>
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">



</head>

<body style="">
   <?php include("menu_agent.php") ?>
    <?php include("modal_dashboard_agent.php") ?>
    <div class="page flex">
        <div class="box">
       
        <div style="margin:10px"><button data-toggle="modal" data-target="#exampleModal5" class="btn btn-primary" style="float:right" > Effectuer une demande </div>

            <center style="font-weight:600;font-size:18px;margin-top:20px;color:rgb(80,80,140)"><em>Historique des demandes </em></center><hr>

            <div class="row entete_for_liste" style="border-bottom:solid 2px rgba(50,50,80,.4);margin:0;padding:0 ">
                <div class="col-md-2">DATE</div>
                <div class="col-md-1">N° </div>
                <div class="col-md-3">IMPRIMANTE</div>
                <div class="col-md-4"> CARTOUCHE(S)</div>
                <div class="col-md-1">STATUT</div>
                <div class="col-md-1">ACTION </div>
            </div>
            <div style="width:auto;max-height:70vh;overflow:hidden; overflow-y:auto;" >
            <?php $request_demande = $bdd->prepare('SELECT * FROM demande where id_compte= ? order by id DESC  ');
            $request_demande->execute(array($_SESSION['id']));
            while ($info_demande = $request_demande->fetch()) {

                $request_identify_printer = $bdd->prepare('SELECT * FROM imprimante where id= ? ');
                $request_identify_printer->execute(array($info_demande['id_imprimante']));
                $det_printer = $request_identify_printer->fetch();

                $printer = $det_printer['ref'];

                $request_identify_car = $bdd->prepare('SELECT * FROM cartouche where id= ? or id= ? or id= ? or id= ?   ');
                $request_identify_car->execute(array($info_demande['id_car1'], $info_demande['id_car2'], $info_demande['id_car3'], $info_demande['id_car4']));

            ?>
     
                <div class="row laliste" >
                    <div class="col-md-2"><?= $info_demande['date_demande'] ?></div>
                    <div class="col-md-1"> <?= $info_demande['id'] ?></div>
                    <div class="col-md-3"> <?= $printer ?></div>
                    <div class="col-md-4">
                                 <?php while($det = $request_identify_car->fetch()){
                                     echo $det['ref1'].$det['couleur'].' (1)';
                                 } 
                                  ?>
                    </div>
                    <div class="col-md-1"><?php 
                    if($info_demande['statut']==1){ ?>
                        <div class="bg-warning" style="padding:3px; width:100%;border-radius:5px;font-size:14px;border:none">En attente </div>
                    <?php }elseif($info_demande['statut']==2){ ?>
                        <div class="bg-danger" style="padding:3px;color:white;border:none; width:100%;border-radius:5px;font-size:14px">Annulé </div>
                     <?php }elseif($info_demande['statut']==3){ ?>
                        <div class="bg-success" style="padding:3px;color:white;border:none; width:100%;border-radius:5px;font-size:14px">Validé </div>
                    <?php  }
                    
                    ?></div>
                    <div class="col-md-1">
                     <?php if($info_demande['statut']==1){  ?>
                        <button class="btn btn-danger" style="margin:3px" onclick="location.href='demande_agent.php?sup=<?=$info_demande['id'] ?>'"><i class="fa fa-trash" aria-hidden="true"></i></button> 

                    <?php  }else{?>
                              ----
                    <?php } ?>
                    </div>
               
            </div>
            <?php } ?>
 </div>

        </div>
    </div>


</body>





<style>
    body{
        overflow-x:hidden;
    }
    #cartouche{
        font-weight:700;
   color:rgb(223, 116, 116)
    }
    .page {
        width: 100vw;
        padding-bottom:100px
    }

    .flex {
        display: flex;
        align-items: center;
        justify-content: center
    }

    .box {
        border-radius: 25px;

        height: auto;
        min-width: 50vw;
        max-width: 95vw;
        padding: 5px;
    }

    .entete-box {

        font-family: georgia, Brush Script Std, cursive;
        font-weight: 800;
        width: 100%;
        font-size: 20px;
        margin-bottom: 30px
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
    .laliste{
            min-height:35px;
    }
    .laliste div{
        border-bottom: solid 1px rgba(100, 100, 100, .1)  ;
        display: flex;
        justify-content:center;
        align-items:center;
        font-weight:600;
        color:rgb(50,50,80);
        width:98vw;
    
    }
    .entete_for_liste div{
        display: flex;
        justify-content:center;
        align-items:center;
        font-weight: 800;
        font-size:16px

    }
    .laliste:nth-child(odd){
        background:rgba(100, 100, 180, .1)
    }
</style>

 