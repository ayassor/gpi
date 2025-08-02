<?php session_start();
$bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8", "root", "");

if (isset($_POST['set_imprimante'])) {
    $set= htmlspecialchars($_POST['set_imprimante']);
    $update= $bdd->prepare('UPDATE user set imprimante= ? where id= ?');
    $update->execute(array($set, $_SESSION['id']));
    header('location: dashboard_agent.php');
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

<body>

<div class="d-flex justify-content-center  w-100" style="background:rgb(240,240,240);height:100vh">
        <div style="background:white;height:400px;min-width:900px;margin-top:100px;border-radius:10px;padding:40px">
                <div style="text-align:center">
                    <h3>ETAPE 2</h3>
                    <p>Sélectionnez votre imprimante</p>
            </div>
                <center>
                <form method="post" style="width:60%">
                    <select name="set_imprimante" class="form-control">
                        <option value="0">Sélectionner</option>
                        <?php $affichage= $bdd->prepare('SELECT * FROM  imprimante where statut = ?');
                               $affichage->execute(array(1));
                               while($aff=$affichage->fetch()){ 
                        ?>
                            <option value="<?=$aff['id']?>"><?=$aff['ref']?></option>

                         <?php } ?>
                    </select>
                    <button type="submit" style="margin-top:50px" class="btn btn-primary">Suivant</button>
                </form>
                 </center>
            
        </div>
</div>

</body>
</html>