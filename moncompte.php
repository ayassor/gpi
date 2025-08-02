<?php $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8", "root", "");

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
    <link rel="stylesheet" href="css/journal.css">


</head>

<body style="overflow:hidden">
    <?php include("menu.php") ?>
    <style>
        .menu_gauche {
            padding: 30px
        }

        .entete_liste div {
            padding-left: 10px
        }

        .notif {
            background: white;
            width: 400px;
            height: 48px;
            position: fixed;
            border-radius: 5px;
            top: 0;
            left: 0;
            font-weight: 600;
            animation: notif 5s both;
            color: green;
        }
    </style>
    <?php $mnct = $bdd->prepare('SELECT * FROM user where id =?');
    $mnct->execute(array($_SESSION['id']));
    $mn = $mnct->fetch()
    ?>

    <div id="app">
        <?php include("journal_assets/modal_journal.php") ?>

        <?php if ($notif == 1) { ?>
            <div class="notif flex">
                Le nouveau compte à été créé <i class="fa fa-check-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>
        <?php } elseif ($notif == 2) {  ?>
            <div class="notif flex" style="color:rgb(150,80,80)">
                veuillez confirmer votre mot de passe à l'identique <i class="fa fa-exclamation-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 3) {  ?>
            <div class="notif flex">
                Désolé, un compte avec le même nom existe déja <i class="fa fa-check-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 4) {  ?>
            <div class="notif flex">
                Information(s) modifiée(s) <i class="fa fa-check-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 5) {  ?>
            <div class="notif flex">
                Compte supprimé <i class="fa fa-check-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 6) {  ?>
            <div class="notif flex" style="color:rgb(150,80,80)">
                Ce compte existe déja <i class="fa fa-exclamation-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 7) {  ?>
            <div class="notif flex" style="color:green">
                Information(s) modifiée(s) <i class="fa fa-exclamation-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 8) {  ?>
            <div class="notif flex" style="color:rgb(150,80,80)">
                Votre mot de passe actuel est erroné <i class="fa fa-exclamation-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 9) {  ?>
            <div class="notif flex" style="color:rgb(150,80,80)">
                veuillez confirmer votre mot de passe à l'identique <i class="fa fa-exclamation-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php } elseif ($notif == 10) {  ?>
            <div class="notif flex" style="color:green">
                Mot de passe modifié <i class="fa fa-exclamation-circle" style="margin-left:5px" aria-hidden="true"></i>
            </div>

        <?php  } ?>


        <!-- Mon compte -->
        <div class="page flex">

        <div class="container">


                <div id="section2" style="height:100%;width:100%;background:white;padding-top:30px;animation: arr 1.2s both">
                    <i class="fa fa-refresh" aria-hidden="true" onclick="location.href='moncompte.php'"></i>
                    <div class="row" style="width:100; ">
                        <div class="col-md-6 " style="padding-left:50px; font-family:georgia, Brush Script Std, cursive;">
                            <img src="img/user.png" style="width:120px;margin-left:10px">
                            <div style="margin-top:20px;font-size:24px"><span style="font-weight:bold">Compte :</span><?= $mn['compte'] ?> </div>
                            <div style="margin-top:20px;font-size:24px"><span style="font-weight:bold">Utilisateur :</span> <?= $mn['utilisateur'] ?></div>
                            <div style="margin-top:20px;font-size:24px"><span style="font-weight:bold">Type de compte :</span><?php if ($mn['droit'] == 1) {
                                                                                                                                    echo "Standard";
                                                                                                                                } elseif ($mn['droit'] == 2) {
                                                                                                                                    echo "Administrateur";
                                                                                                                                } ?></div>
                            <div style="margin-top:20px;font-size:24px"><span style="font-weight:bold">Date création :</span> <?= $mn['date_creation'] ?></div>

                        </div>
                        <div class="col-md-6 flex">
                            <center>
                                <button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal4" style="margin-bottom:15px">Modifier mes informations</button><br>
                                <button class="btn btn-warning" data-toggle="modal" data-target="#exampleModal5" style="margin-bottom:15px">Modifier mot de passe</button><br>
                            </center>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        </div>

        <style>
            #section2 .row .col-md-6 {
                padding-left: 20px
            }
            .page{
                width:100%;
                
            }
            .page .container{
                box-shadow: 1px 1px 15px rgb(230,230,230);
                margin-top:50px;
                padding:50px;
                border-radius:10px;
                background-color: white;

            }
            .page .container #section2 .fa{
                float:right;
                font-size: 22px;
                color:gray;
                position: relative;
            } 
            .page .container #section2 .fa:hover{
                transition: ease-in-out .2s;
                color:black
            } 
        </style>





















    </div>


    </div>

    <?php include("moteur_vue/moteur_journal.php");  ?>


</html>


<?php if ($notif == 0) { ?>
    <style>
        .menu_gauche {
            padding: 50px;
            background: rgb(220, 220, 250);
            height: 100vh;
            z-index: 1000;
            animation: gliss 1s both;
        }
    </style>

<?php } else { ?>
    <style v-if="after_action != 3">
        .menu_gauche {
            padding: 50px;
            background: rgb(220, 220, 250);
            height: 100vh;
            z-index: 1000;
        }
    </style>
<?php } ?>