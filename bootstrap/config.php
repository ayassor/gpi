<?php

$db = new PDO('mysql:host=localhost;dbname=gestionressourceshumaines', 'root', '');

// récupérer tous les utilisateurs
$sql = "SELECT * FROM utilisateur";
	 
try{
 
 $stmt = $bd->query($sql);
 
 if($stmt === false){
    die("Erreur");
 }
 
}catch (PDOException $e){
    echo $e->getMessage();
}

?>
<html lang="en">
    <head>
            <!--------------- Required meta tags ---------------->
            <meta charset="utf-8">
            <!--------------- Bootstrap CSS ---------------------->
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
            <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
            <title>GestionPersonnel</title>
    </head>
  <body>
    <?php require('header.php') ?>
    <div class="config_page">    
         <div style="width:95%;height:95%;background-color:white;padding:20px">
            <h2><strong><i class="fa fa-wrench" aria-hidden="true"></i> Panneaux De Configuration</strong> </h1><hr style="color:rgba(20,20,50,.9)" />

            
             <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                <p>><?php echo htmlspecialchars($row['id']); ?></p>


                <?php endwhile; ?>

         </div>
    </div>

<style>
  nav ul li .a2{
  color:cyan;
  background:#1e1e1e;
  border-left-color:cyan;
  text-decoration:none;
}
.config_page{
  width:(100vw);
  text-align:center;
  background-color:rgba(0,0,0,.2);
  height:500px;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
</style>
    <script>
  $('na ul li').click(function(){
    $(this).addClass("active").siblings().removeClass("active")
  });
</script>
        <!-- jQuery first, then Popper.js, then Bootstrap JS ----->
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    </body>
</html>