<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 

     include("function_add_journal.php");

$notif=0;


    if(isset($_POST['receveur'])){
        $receveur=htmlspecialchars($_POST['receveur']);
        $nombre=htmlspecialchars($_POST['nombre']);
        $id_produit=htmlspecialchars($_POST['id_produit']);
        $direction=htmlspecialchars($_POST['direction']);
        $date_sortie=date('Y-m-d');

        $insert_sortie=$bdd->prepare('INSERT INTO sortie ( id_produit , receveur , nombre, date_sortie ,direction, statut) VALUES (?,?,?,?,?,?)');
        $insert_sortie->execute(array($id_produit , $receveur , $nombre ,$date_sortie ,$direction, 1));

        $update_sortie=$bdd->prepare('UPDATE cartouche SET stock = stock-? where id = ?');
        $update_sortie->execute(array($nombre , $id_produit ));

        $identification_cartouche=$bdd->prepare('SELECT * FROM cartouche where id = ?');
        $identification_cartouche->execute(array($id_produit));

        while($var=$identification_cartouche->fetch()){
            $ref1_cartouche=$var['ref1'];
            $ref2_cartouche=$var['ref2'];
        }

        $date_time_sortie=date('Y-m-d H:i:s');
        add_journal($date_time_sortie,"sortie", "fourniture de ".$nombre." cartouche(s) ".$ref1_cartouche." ".$ref2_cartouche." à ".$receveur , 1 );

        $notif = 2;
                    
        
    }

     if(isset($_GET['sup'])){
        $sup=htmlspecialchars($_GET['sup']);
        $rec=$bdd->prepare('UPDATE cartouche SET statut = ? where id=?');
        $rec->execute(array(2,$sup));

        $notif = 1;
     }



    if(isset($_POST['ref1'])){
        $marque=htmlspecialchars($_POST['marque']);
        $ref1=htmlspecialchars($_POST['ref1']);
        $ref2=htmlspecialchars($_POST['ref2']);
        $type=htmlspecialchars($_POST['type']);
        $couleur=htmlspecialchars($_POST['couleur']);
        $stock=htmlspecialchars($_POST['stock']);



        $name=$_FILES['image']['name'];
        

        $extension= strrchr($name, ".");
        $file_tmp_name = $_FILES['image']['tmp_name'];
        $file_dest = 'files/'.$name;
    
        $extension_autorisation = array('.jpg', '.JPG' , '.png', '.PNG');
    
                if(in_array($extension,$extension_autorisation)){
                if(move_uploaded_file($file_tmp_name,$file_dest));
                $request_insert=$bdd->prepare('INSERT INTO cartouche ( ref1, ref2 ,img, marque, type_cartouche,couleur,stock ) VALUES (?,?,?,?,?,?,?)');
                $request_insert->execute(array($ref1, $ref2, $name, $marque , $type , $couleur , $stock ));
                $r=1;
                $notif=3;
                }
        }




        if(isset($_POST['ref1_mode'])){
            $id=htmlspecialchars($_POST['id']);
            $marque=htmlspecialchars($_POST['marque_mode']);
            $ref1=htmlspecialchars($_POST['ref1_mode']);
            $ref2=htmlspecialchars($_POST['ref2_mode']);
            $type=htmlspecialchars($_POST['type_mode']);
            $couleur=htmlspecialchars($_POST['couleur_mode']);
            $stock=htmlspecialchars($_POST['stock_mode']);

            $name=htmlspecialchars($_POST['hold_img']);
            

              if(isset($_FILES['image_mode']['name'])) {
                  
                    $name=$_FILES['image_mode']['name'];
                     
            
                    $extension= strrchr($name, ".");
                    $file_tmp_name = $_FILES['image_mode']['tmp_name'];
                    $file_dest = 'files/'.$name;
                
                    $extension_autorisation = array('.jpg', '.JPG' , '.png', '.PNG');
                
                            if(in_array($extension,$extension_autorisation)){
                            if(move_uploaded_file($file_tmp_name,$file_dest));
                            $request_update=$bdd->prepare('UPDATE cartouche SET ref1 = ?, ref2 = ? ,img = ?, marque = ?, type_cartouche = ?,couleur = ?,stock = ? where id = ?');
                            $request_update->execute(array($ref1, $ref2, $name, $marque , $type , $couleur , $stock, $id ));
                            $r=1;
                            $notif=4;
                            }
                   
                }else{

                    

                    $request_update=$bdd->prepare('UPDATE cartouche SET ref1 = ?, ref2 = ? ,img = ?, marque = ?, type_cartouche = ?,couleur = ?,stock = ? where id = ?');
                    $request_update->execute(array($ref1, $ref2, $name, $marque , $type , $couleur , $stock,$id ));
                    $notif=4;

                } 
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
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" >
        <link rel="stylesheet" href="css/cartouche.css">
     

    </head>  
                
    <body style="overflow:hidden"> 
        <?php include("menu.php") ?>

      
 

    <div id="app">


  





        
            <?php if ($notif == 2 ){?>
                <div class="notif flex">
                    La sortie a bien été enrégistré <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>
            <?php }elseif($notif == 1 ){  ?>
                <div class="notif flex">
                    La suppression a été éffectué avec success <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>

            <?php }elseif($notif == 3 ){  ?>
                <div class="notif flex">
                    L'article a bien été créé <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>

           <?php }elseif($notif == 4 ){  ?>
                <div class="notif flex">
                    L'article a bien été modifié <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>

            <?php  } ?>


     <div class="row">

       
 
       <div v-if="sup[sup.length - 1] > 0 || sup[sup.length - 1] < 0" v-on:click="fermer()"  style="background:rgb(0,0,0,.2);z-index:1000;position:fixed;top:50px;left:0;width:100vw;height:calc(100vh - 50px);animation:flou .5s both" >
       
       </div>
       

        <div  class="col-md-12" >
    
                <?php include("cartouche_assets/cartouche_tbl1.php") ?>

        </div>
        <div  style="position:fixed;right:0;top:50px;width:30vw;z-index:10000000"  >

               <transition name="gl">
              
               <?php include("cartouche_assets/formulaire_enregistrement_cartouche.php") ;?> 
               
               <?php include("cartouche_assets/formulaire_modification_cartouche.php") ;?>

               <?php include("cartouche_assets/fiche_sortie.php") ;?>
              
               <?php include("cartouche_assets/fiche_technique_cartouche.php") ;?>
        </transition>   

  
        
    </div>


     </div>

          <?php include("moteur_vue/moteur_cartouche.php");  ?>

</html>