<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 

$notif=0;
        if(isset($_POST['id_produit'])){

            $nb=htmlspecialchars($_POST['nb'] );
            $facture=htmlspecialchars($_POST['facture'] );

            $get_last_id=$bdd->query('SELECT * FROM approvisionnement order by id DESC LIMIT 1 ');
            $get_id=$get_last_id->fetch();
            $last_id=$get_id['numero_approvisionnement'];
            $next_id=$last_id+1;

            $count=0;

            while($count < $nb) {
                    $id_produit=htmlspecialchars($_POST['id_produit'][$count] );
                    $quantitee=htmlspecialchars($_POST['quantitee'][$count] );

                    $req_element= $bdd->prepare('INSERT INTO approvisionnement (numero_approvisionnement, id_produit , quantitee , id_user ,facture) VALUES (? ,? , ?, ?, ?)');
                    $req_element->execute(array($next_id,$id_produit,$quantitee , 0, $facture));

                    $update_stock= $bdd->prepare('UPDATE cartouche SET stock = stock+? where id= ?');
                    $update_stock->execute(array($quantitee ,$id_produit));

                    $notif=2;

                    $count=$count + 1;

            }      

            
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
        <link rel="stylesheet" href="css/approvisionnement.css">
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" >
      
     

    </head>  
                
    <body style="overflow:hidden"> 
        <?php include("menu.php") ?>

    <div id="app">

               <div v-if="sup[sup.length - 1] == -1 || sup[sup.length - 1] == NULL">  <?php include("approvisionnement_assets/approvisionnement_tbl1.php") ?></div>

               <div class="row" v-if="sup[sup.length - 1] == -2">  <?php include("approvisionnement_assets/approvisionnement_tbl2.php") ?></div>

                


             
              

  
        
    </div>


     </div>

          <?php include("moteur_vue/moteur_approvisionnement.php");  ?>

</html>
<style>

.fa-chevron-circle-left{
           font-size:30px;
           color:gray;
}
.fa-chevron-circle-left:hover{
           font-size:33px;
           transition:.1s;
           color:black
}
    </style>