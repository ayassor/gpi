<?php session_start(); 
 $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 

    $error=0;
    $cl=1;


    if(isset($_POST['imprimante'])){
        $impri=htmlspecialchars($_POST['imprimante']);
        $set_imprimante=$bdd->prepare('UPDATE user SET imprimante =? WHERE id = ?');
        $set_imprimante->execute(array($impri,$_SESSION['id']));
        $error="Votre imprimante a bien été mise à jour";
        
    }


    
   $request= $bdd->prepare('SELECT * FROM user where id= ? ');
   $request->execute(array($_SESSION['id']));
   $use= $request->fetch();
    if($use) {
        $nom=$use['utilisateur'];
        $direction=$use['direction'];
       
                $request2= $bdd->prepare('SELECT * FROM imprimante where id= ? ');
                $request2->execute(array($use['imprimante']));
                $imp= $request2->fetch();

                $imprimante=$imp['ref'];
                $cartouche="";
                $request3= $bdd->prepare('SELECT * FROM cartouche where id= ? or id= ? or id= ? or id= ?   ');
                $request3->execute(array($imp['car1'],$imp['car2'],$imp['car3'],$imp['car4']));
                while($car= $request3->fetch()){
                      $cartouche=$cartouche." ".$car['ref1']." ".$car['couleur']." , "; 
                }

     
    }


    if(isset($_POST['name'])){
        $name=htmlspecialchars($_POST['name']);
        $set_name=$bdd->prepare('UPDATE user SET utilisateur =? WHERE id = ?');
        $set_name->execute(array($name,$_SESSION['id']));
        $nom= $name;
        $error="Votre nom a bien été mis à jour";
        
    }


    if(isset($_POST['direction'])){
        $direction=htmlspecialchars($_POST['direction']);
        $set_direction=$bdd->prepare('UPDATE user SET direction =? WHERE id = ?');
        $set_direction->execute(array($direction,$_SESSION['id']));
        $error="Votre direction a bien été mise à jour";
        
    }

 


    
    if(isset($_POST['mdpa'])){
        $mdpa=htmlspecialchars($_POST['mdpa']);
        $mdp1=htmlspecialchars($_POST['mdp1']);
        $mdp2=htmlspecialchars($_POST['mdp2']);

        if($mdp1 == $mdp2){
        $r=$bdd->prepare('SELECT * FROM user where id=? ');    
        $r->execute(array($_SESSION['id']));
        $rr=$r->fetch();
            if(password_verify($mdpa, $rr['pw'])){
            $mdp=password_hash($mdp2, PASSWORD_ARGON2I);
            $req2= $bdd->prepare('UPDATE user SET pw=? where id=?');
            $req2->execute(array($mdp,$_SESSION['id']));

            $error="Votre mot de passe a bien été mis à jour";
            
            }else{
                $error="Votre mot de passe actuel ne correspond pas !";
                $cl=2;
            }

        }else{
            $error="Veuillez confirmer votre nouveau mot de passe à l'identique  !";
            $cl=2;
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
      
     

    </head>  
                
    <body style="overflow:hidden"> 
    <?php include("menu_agent.php") ?>
    <?php include("modal_dashboard_agent.php") ?>


    <div style="width:100vw;height:calc(100vh - 50px);overflow-y:auto;">
                
        <center style="margin-top:50px;">
        
                    <?php  if($error != 0 AND $cl ==1){  ?>
                         <div class="alert alert-success alert-dismissible fade show" role="alert" style="width:80vw">
                                    <strong>Notification</strong> <?=$error ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                         </div>
                        
                    <?php  }elseif($error != 0 AND $cl != 1){ ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="width:80vw">
                                    <strong>Notification</strong> <?=$error ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                        </div>
                    <?php } ?>
                    
   <div style="background:white;width:80%;padding:50px;padding-top:10px;border-radius:5px;box-shadow:1px 1px 35px rgb(210,210,210)">
   <div style="margin:10px"><button class="btn btn-primary" style="float:right" onclick="location.href='demande_agent.php'">Demande </div>
          <div class="row laliste">
              <div class="col-md-4">Nom d'utilisateur</div>
              <div class="col-md-4"><?=$_SESSION['compte']?></div>
              <div class="col-md-4  ">-</div>
          </div>
         
          <div class="row laliste">
              <div class="col-md-4">Nom & prénom </div>
              <div class="col-md-4"><?=$nom?></div>
              <div class="col-md-4"><button class="btn btn-warning" data-toggle="modal" data-target="#exampleModal1"><i class="fa fa-pencil" aria-hidden="true"></i></button></div>
          </div> 
          <div class="row laliste">
              <div class="col-md-4">Mot de passe</div>
              <div class="col-md-4">****</div>
              <div class="col-md-4"><button class="btn btn-warning" data-toggle="modal" data-target="#exampleModal2"><i class="fa fa-pencil" aria-hidden="true"></i></button></div>
          </div>
          <div class="row laliste">
              <div class="col-md-4">Direction</div>
              <div class="col-md-4"><?=$direction?></div>
              <div class="col-md-4"><button class="btn btn-warning" data-toggle="modal" data-target="#exampleModal3"><i class="fa fa-pencil" aria-hidden="true"></i></button></div>
          </div>
          <div class="row laliste">
              <div class="col-md-4">Imprimante</div>
              <div class="col-md-4"><?=$imprimante ?></div>
              <div class="col-md-4"><button class="btn btn-warning" data-toggle="modal" data-target="#exampleModal4" ><i class="fa fa-pencil" aria-hidden="true"></i></button></div>
          </div>
          <div class="row laliste">
              <div class="col-md-4">Cartouche(s)</div>
              <div class="col-md-4"><?=$cartouche?></div>
              <div class="col-md-4">-</div>
          </div>

   </div>
</center>


    </body>

</html>


<style>

body{
    background:rgb(245,245,245);
    
}
.flex{
    display:flex;
    align-items:center;
    justify-content:center;
}
.box{
    height:180px;
    width:100%;
    box-shadow:1px 1px 15px rgb(220,220,220);
    padding:10px
    ;font-weight:600;
    background:white;
   
}


.dash_btn{
    float:left;
    margin-right:20px;
}

.liste{
   width:98%;background:white

}
.liste div{
   border:solid 1px rgb(200,200,250);
   border-bottom:solid 2px rgb(200,200,250);
   border-right:0px;
   height:30px
}
.liste div:nth-child(3){
   border-right:solid 1px rgb(200,200,250);
}
#dashboard{
    font-weight:700;
   color:rgb(223, 116, 116)
  
}
.sp div .box span{
   color:rgb(280,80,180);
   font-size:35px;
   margin-top:20px;
   font-family: cursive;
   font-style:oblique;
  
}
.box .row .col-md-6{
    font-weight:800;
    font-size:26px;
    text-align:left;
    font-family:georgia, Brush Script Std, cursive;
    height:100%;
    
}

.box .row .col-md-6 div:nth-child(1){
margin-top:;
}
.box .row .col-md-6 div:nth-child(2){
font-size:30px
}

.box1 .row .col-md-6 div:nth-child(2){
color:rgb(100,100,250);

}

.box2 .row .col-md-6 div:nth-child(2){
color:rgb(100,250,100);

}

.box3 .row .col-md-6 div:nth-child(2){
color:rgb(250,100,100);

}

.box .row .col-md-6:nth-child(2){

 
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;

}
.box .row{
 
    height:100%
}



 
.laliste{
    border-bottom:solid 2px rgb(220,220,240);
    width:100%;
    margin-bottom:10px
}

.laliste div:nth-child(1) {
    text-align:left;
     font-weight:600;
     font-size: 20px;
     color: rgb(100,100,100);
}
.laliste div:nth-child(3) {
    text-align:right;
   
}
    </style>