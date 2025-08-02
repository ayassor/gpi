<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 
$dt1=0;
$dt2=0;
if(isset($_GET['dt1'])){

    $dt1=htmlspecialchars($_GET['dt1']);
    $dt2=htmlspecialchars($_GET['dt2']);
 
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
        <link rel="stylesheet" href="css/sortie.css">
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" >
        <link rel="stylesheet" type="text/css" href="datatable/datatables.css"/>
      
     

    </head>  
                
    <body style="overflow:hidden"> 
        <?php include("menu.php") ?>

    <div id="app">

         <div class="row">


         <div class="col-md-12" >
                 
              
                  <?php 
                  if($dt1 == 0 AND $dt2 == 0){  
                    
                        include("sortie_assets/sortie_tbl1.php");

                  }else{
                        include("sortie_assets/sortie_tbl2.php");
                  }
                  
                   ?>

         </div>
       


     </div>

          <?php include("moteur_vue/moteur_sortie.php");  ?>

 
      <script type="text/javascript" src="datatable/datatables.min.js"></script>

      <script>
  
	
            $(document).ready( function () {
                $('#table_id').DataTable();
            } );
      </script>

</html>