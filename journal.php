<?php $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8", "root", "");

if (isset($_GET['set'])) {
    $set = htmlspecialchars($_GET['set']);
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
        <div class="row container" v-if="section[section.length - 1] == 2  ||  after_action == 2 && section[section.length - 1] != 3 && section[section.length - 1] != 1">

            <?php include("journal_assets/moncompte.php") ?>

        </div>

        <!-- AUTRES  -->
        <div class="row" v-else-if="section[section.length - 1] == 3 && section[section.length - 1] != 1 && section[section.length - 1] != 2">

            <?php include("journal_assets/autres.php") ?>

        </div>


        <!-- journal  -->
        <div class="row" v-else-if="section[section.length - 1] == 1 ">

            <?php include("journal_assets/journal.php") ?>

        </div>
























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