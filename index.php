<?php   session_start();
$bdd = new PDO("mysql:host=localhost;dbname=gpi;charset=utf8","root",""); 

$error=1;
if(isset($_POST['compte'])){
    $compte=htmlspecialchars($_POST['compte']);
    $pw=htmlspecialchars($_POST['pw']);

    $select = $bdd->prepare("SELECT * FROM user WHERE compte = ? and statut =? ");
    $select->execute(array($compte , 1));
    $use= $select->fetch();
    if($use) {
             
        if (password_verify( $pw, $use['pw'])){

                $_SESSION['id'] = $use['id'];
                $_SESSION['compte'] = $use['compte'];
                $_SESSION['statut'] = $use['droit'];
                if($_SESSION['statut'] == 1 or $_SESSION['statut'] == 2){
                    header('location: dashboard.php');
                }elseif($_SESSION['statut'] == 3){
                    header('location: dashboard_agent.php');
                }
                
                
        }else{
            $error="Mot de passe erroné";
        }
    }else{
            $error="Désolé, ce compte n'existe pas";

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
                
    <body> 
        <div class="flex" style="width:100%;height:100vh;">
        <div>
             <div class="con_box">
            <center> <img src="img/user.png" style="margin-top:-70px;width:60px"></center>
            <center style="font-weight:600;font-size:20px">GPI\connexion</center>
                  <?php if($error != 1){ ?>
                  <center style="color:red;font-weight: "><i class="fa fa-exclamation-triangle" style="color:rgb(200,100,100)" aria-hidden="true"></i>   <?php echo $error; ?>  </center>
                  <?php } ?>
                 <form method="POST" class="form-group">

                     <span class="icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                     <input autocomplete="off" type="text" class="form-control" name="compte" placeholder="Nom d'utilisateur"></input>
                     
                     <span class="icon"><i class="fa fa-unlock-alt" aria-hidden="true"></i></span>
                     <input autocomplete="off" type="password" name="pw" class="form-control" placeholder="Mot de passe"></input>
                   

                     <center style="margin-top:40px">
                     <button class="btn btn-primary" type="submit" >connexion</button>
                    </center>
                 </form>
                
            </div>
            <center style="font-size:12px;font-weight:600;margin-top:30px;color:rgb(190,190,190)">gpi Copyright 2022 </center>
        </div>   
        </div>


     <style>
         body{
             background: rgb(240,240,250);

             
         }
         .flex{
             display:flex;
             align-items:center;
             justify-content:center;
         }
         .con_box{
             box-shadow:1px 1px 15px rgba(180,180,230,.5);
             min-width:400px;
             height:400px;
             padding:20px;
             border-radius:4px;
             background:white
         }
         .form-group label{
             font-weight:700px;
           
         }
         .form-control{
             border:none;
             border-bottom:solid gray 1px;
           
             border-radius:0px;
             outline:0;
         }
         .form-control:focus{
             box-shadow:0px 0px 0px;
             border-bottom:solid blue 2px;
             
         }
         .form-control::after{
             
             
         }
         .icon i {
         margin-top:20px;

          
        }


     </style>   

    </body>
</html>