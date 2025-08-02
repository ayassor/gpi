<?php $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8", "root", "");


if (isset($_POST['ref'])) {
    $ref = htmlspecialchars($_POST['ref']);
    $quantite = htmlspecialchars($_POST['quantite']);
    $type = htmlspecialchars($_POST['type']);
    $actu = date('Y-m-d');
    $name = $_FILES['fichier']['name'];


    $extension = strrchr($name, ".");
    $file_tmp_name = $_FILES['fichier']['tmp_name'];
    $file_dest = 'files/' . $name;

    $extension_autorisation = array('.pdf', '.PDF');

    if (in_array($extension, $extension_autorisation)) {
        if (move_uploaded_file($file_tmp_name, $file_dest));
        $request_insert = $bdd->prepare('INSERT INTO imprimante ( ref ,quantite,nature,img ) VALUES (?,?,?,?)');
        $request_insert->execute(array($ref, $quantite, $type, $name));
        $r = 1;
    }
}

$nb_cartouche = 0;
$request_1 = $bdd->prepare('SELECT * FROM cartouche where statut=?');
$request_1->execute(array(1));
while ($count_cartouche = $request_1->fetch()) {
    $nb_cartouche = $nb_cartouche + $count_cartouche['stock'];
}

$nb_imprimante = 0;
$request_2 = $bdd->prepare('SELECT * FROM imprimante where statut =?');
$request_2->execute(array(1));
while ($count_imprimante = $request_2->fetch()) {
    $nb_imprimante = $nb_imprimante + $count_imprimante['quantite'];
}

$nb_user = 0;
$request_3 = $bdd->prepare('SELECT * FROM user where statut =?');
$request_3->execute(array(1));
while ($count_user = $request_3->fetch()) {
    $nb_user = $nb_user + 1;
}

$nb_demande = 0;
$request_4 = $bdd->prepare('SELECT * FROM demande where statut =?');
$request_4->execute(array(1));
while ($count_demande = $request_4->fetch()) {
    $nb_demande = $nb_demande + 1;
}

$stock = 0;
$request_6 = $bdd->prepare('SELECT * FROM cartouche where stock= ?');
$request_6->execute(array(0));
while ($stock_cartouche = $request_6->fetch()) {
    $stock = $stock + 1;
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
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/counter.js"></script>



</head>

<body style="overflow:hidden">
    <?php include("menu.php") ?>

    <div style="width:100vw;height:calc(100vh - 50px);overflow-y:auto;">
        <center>
            <div class="row sp" style="margin-top:50px;width:80%">
                <div class="col-md-4 flex">
                    <div class="box  box1">
                        <div class="row">
                            <div class="col-md-6">
                                <div> Consommables <br> <span>(en stock)</span> </div>
                                <div class="row">
                                    <div class="col-md-4"><img src="img/leaf_clients2.png" >  </div>
                                    <div class="col-md-4"><div class="num flex"><?= $nb_cartouche ?></div></div>
                                    <div class="col-md-4"><img src="img/leaf_clients1.png"></div>
                                </div>
                            </div>
                            <div class="col-md-6"><img src="img/package.png" style="height:80px" /></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 flex">
                    <div class="box  box2">
                        <div class="row">
                            <div class="col-md-6">
                                <div> Machines <br> <span>(en stock)</span> </div>
                                <div class="row">
                                    <div class="col-md-4"><img src="img/leaf_clients2.png" >  </div>
                                    <div class="col-md-4"><div class="num flex"><?= $nb_imprimante ?></div></div>
                                    <div class="col-md-4"><img src="img/leaf_clients1.png"></div>
                                </div>
                            </div>
                            <div class="col-md-6"><img src="img/printer.png" style="height:80px" /></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 flex">
                    <div class="box  box3">
                        <div class="row">
                            <div class="col-md-6">
                                <div> Demandes <br> <span >(en attente) </span> </div>
                                <div class="row">
                                    <div class="col-md-4"><img src="img/leaf_clients2.png" >  </div>
                                    <div class="col-md-4"><div class="num flex"><?=$nb_demande?></div></div>
                                    <div class="col-md-4"><img src="img/leaf_clients1.png"></div>
                                </div>
                            </div>
                            <div class="col-md-6"><img src="img/alert-mail.png" style="height:80px" /></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 flex">
                    <div class="box  box4">
                        <div class="row">
                            <div class="col-md-6">
                                <div> Alert stock <br><span>(épuisé)</span></div>
                                <div class="row">
                                    <div class="col-md-4"><img src="img/leaf_clients2.png" >  </div>
                                    <div class="col-md-4"><div class="num flex"><?= $stock?></div></div>
                                    <div class="col-md-4"><img src="img/leaf_clients1.png"></div>
                                </div>
                            </div>
                            <div class="col-md-6"><img src="img/bell (1).png" style="height:80px" /></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 flex">
                    <div class="box  box5">
                        <div class="row">
                            <div class="col-md-6">
                                <div> Utilisateurs <br> <span>(actif) </span> </div>
                                <div class="row">
                                    <div class="col-md-4"><img src="img/leaf_clients2.png" >  </div>
                                    <div class="col-md-4"><div class="num flex"><?= $nb_user ?></div></div>
                                    <div class="col-md-4"><img src="img/leaf_clients1.png"></div>
                                </div>
                            </div>
                            <div class="col-md-6"><img src="img/users.png" style="height:80px" /></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 flex">
                    <div class="box  box6">
                        <div class="row">
                            <div class="col-md-6">
                                <div> Section<br><span>(heure d'ouverture)</span> </div>
                                <div class="row">
                                    <div class="col-md-4"><img src="img/leaf_clients2.png" >  </div>
                                    <div class="col-md-4"><div class="num flex">0</div></div>
                                    <div class="col-md-4"><img src="img/leaf_clients1.png"></div>
                                </div>
                            </div>
                            <div class="col-md-6"><img src="img/user (4).png" style="height:80px" /></div>
                        </div>
                    </div>
                </div>


            </div>
            <center style="font-size:12px;font-weight:600;margin-top:30px;color:rgb(120,120,120)">gpi Copyright 2022 </center>


</body>

<script>
    $(document).ready(function() {
        $('.num').counterUp({
            time: 1200
        });
    });
</script>

</html>
<style>
   

    .box .row .col-md-6 {
        font-weight: 800;
        font-size: 26px;
        text-align: left;
        font-family: georgia, Brush Script Std, cursive;
        height: 100%;

    }

    .box .row .col-md-6 div:nth-child(1) {
        margin-top: 10%;
    
    }
    .box .row .col-md-6 div:nth-child(1) span{
       font-size:16px;
       color:gray;
       margin:0px
    
    }

    .box .row .col-md-6 div:nth-child(2) {
        font-size: 50px
    }
    .box .row .col-md-6 .row div:nth-child(1)  {
        margin:0;
        padding:0;
        display: flex;
        text-align: center;
        justify-content: center;

    }
    .box .row .col-md-6 .row div:nth-child(3)  {
        margin:0;
        padding:0;
        display: flex;
        text-align: center;
        justify-content: center;

    }
    .box .row .col-md-6 .row div img{
    height:50px;
    margin-top:20px;
    
    }

    .box1 .row .col-md-6 div:nth-child(2) {
        color: rgb(100, 100, 250);

    }

    .box2 .row .col-md-6 div:nth-child(2) {
        color: rgb(100, 250, 100);

    }

    .box3 .row .col-md-6 div:nth-child(2) {
        color: rgb(250, 100, 100);

    }
    .box4 .row .col-md-6 div:nth-child(2) {
  
        color: rgb(0, 250, 150);

    }
    .box5 .row .col-md-6 div:nth-child(2) {
      color: rgb(250, 100, 250);
    }
    .box6 .row .col-md-6 div:nth-child(2) {
        color: rgb(100, 100, 100);

    }

    .box .row .col-md-6:nth-child(2) {


        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;

    }

    .box .row {

        height: 100%
    }
 
</style>