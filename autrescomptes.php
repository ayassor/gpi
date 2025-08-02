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




        <!-- AUTRES  -->
        <div class="page w-100 flex">
            <div class="table flex" >
                <div id="section3" style="height:100%;width:95%;background: ;margin:0;padding:0">

                    <div class="section-button w-100" style="padding:10px">
                    <?php  if($_SESSION['statut'] == 1) { ?>
                        <button type="button" class="btn btn-primary "  data-toggle="modal" data-target="#exampleModal">
                            Nouveau compte
                         </button>
                   <?php  }else{ ?>

                    <button type="button" class="btn btn-primary " style="cursor:not-allowed" >
                            Nouveau compte
                         </button>
                    <?php } ?>
                         <i class="fa fa-refresh" style="float:right;font-size:22px;margin:10px" aria-hidden="true" onclick="location.href='autrescomptes.php'"></i>
                       

                    </div>
                    <div class="row entete_user_list" style="width:100%;padding:0;margin:0;overflow-x:hidden;">
                        <div class="col-md-1">N°</div>
                        <div class="col-md-3">Compte</div>
                        <div class="col-md-3">Nom & prénom</div>
                        <div class="col-md-3">Droits</div>
                        <div class="col-md-2">Action</div>
                    </div>
                    <div style="overflow-x:hidden;overflow-y:auto; max-height:calc(100vh - 140px)">
                        <div class="row user_list" v-for="cp in comptes" style="width:100%;padding:0;margin:0">
                            <div class="col-md-1">{{cp.i}}</div>
                            <div class="col-md-3">{{cp.compte}}</div>
                            <div class="col-md-3">{{cp.utilisateur}}</div>
                            <div class="col-md-3">{{cp.droit}}</div>
                            <div class="col-md-2">
                                 <?php  if($_SESSION['statut'] == 1) { ?>
                                    <button type="button" v-if="cp.setdroit != 1" class="btn btn-warning" v-on:click="modifier(cp.id , cp.compte, cp.utilisateur, cp.droit)" data-toggle="modal" data-target="#exampleModal2"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                                    <button class="btn btn-danger" v-if="cp.setdroit != 1"  v-on:click="modifier(cp.id, cp.compte )" data-toggle="modal" data-target="#exampleModal3"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                    <button type="button" v-if="cp.setdroit == 1" class="btn btn-secondary" disabled="disabled" ><i class="fa fa-pencil" aria-hidden="true"></i></button>
                                    <button class="btn btn-secondary" v-if="cp.setdroit == 1" disabled="disabled" ><i class="fa fa-trash" aria-hidden="true"></i></button>

                                <?php }else{ ?>
                                    <button type="button" style="cursor:not-allowed"  class="btn btn-warning" ><i class="fa fa-pencil" aria-hidden="true"></i></button>
                                    <button class="btn btn-danger "  style="cursor:not-allowed"   ><i class="fa fa-trash" aria-hidden="true"></i></button>
                                <?php } ?>

                            </div>
                        </div>
                    </div>

                </div>




            </div>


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