<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); ?>
<html><link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css"></html>
<?php 

$dt1=htmlspecialchars($_GET['dt1']);
$dt2=htmlspecialchars($_GET['dt2']);

?>
   </head>  
                
<body style="overflow:hidden"> 
    <?php include("../menu.php") ?>

                                
            <center><h2>tableau récapitulatif de <?=$dt1?> à <?=$dt2?> </h2></center>
            <?php 
            $req_20 = $bdd->prepare('SELECT * FROM sortie where date_sortie >= ? and date_sortie <= ? ');
            $req_20->execute(array($dt1,$dt2));

                    while($p=$req_20->fetch()){
            ?>
                
                    <div class="row">
                        <div class="col-md-3"><?=$p['id']?></div>
                        <div class="col-md-3"></div>
                        <div class="col-md-3"></div>
                        <div class="col-md-3"></div>
                    </div>

            <?php }?>

</body>