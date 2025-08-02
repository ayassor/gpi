<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8", "root", "");
 

     if($_SESSION['statut'] == 3){
           
          $profil_verif = $bdd->prepare('SELECT * FROM user where id= ? ');
          $profil_verif->execute(array($_SESSION['id']));
          $use = $profil_verif->fetch();
          if($use['direction'] == 0){
               header('location: renseignement_etape1.php');
          }else{

               if($use['imprimante'] == 0){
                    header('location: renseignement_etape2.php');

               }else{

               }
          }
     }else{ 
          header('location: index.php');
     }
?>