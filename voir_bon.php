<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 


if(isset($_POST['supr'])){
    $supr=htmlspecialchars($_POST['supr']);
    $sup=$bdd->prepare('UPDATE bons SET statut =? where id=?');
    $sup->execute(array(1,$supr));

    header('location: bons.php?notif=1');

}
if(isset($_GET['id'])){
    $id=htmlspecialchars($_GET['id']);
     
    $qtt_total=0;
    $req20 = $bdd->prepare('SELECT * FROM bons_element  where id_bons=?');
    $req20->execute(array($id));
    while($add = $req20->fetch()){
        $qtt_total=$qtt_total + $add['qtt'];
    }
    $req22 = $bdd->prepare('SELECT * FROM bons  where id=?');
    $req22->execute(array($id));
    $dtt = $req22->fetch();$dtt=$dtt['date_creation'];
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
        <link rel="stylesheet" href="css/bons.css">

    </head>  
                
    <body style="overflow:hidden"> 
        <?php include("menu.php") ?>

 

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Suppression du bon</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST">
      <div class="modal-body">
           voulez-vous réelement supprimer ce bon?
           <input type="hidden" name="supr" value="<?=$id ?>">
     
      </div>
      <div class="modal-footer">
    <input style="float:right;margin-top:25px" type="submit"  class="btn btn-danger" value="oui" >
     </div> 
      </div></form>
    </div>
  </div>
</div>



<div style="width:100%;overflow-y:auto;height:calc(100vh - 50px)">

<div id="app">
<div class="flex" style="width:100%">
    <div style="width:70%;margin-top:30px;background:white;box-shadow: 1px 1px 30px rgb(200,200,250);padding:30px;min-height:90vh;padding-top:5px">
   
    <i class="fa fa-arrow-left" clssse="icone-retoure" aria-hidden="true" style="font-size:22px;color:rgb(70,70,150);cursor:pointer" onclick="location.href='bons.php'"></i><br>
    <span style="font-weight:700;font-size:22px;   color:rgb(50,50,70);"> BON DE COMMANDE N° <?=$id?></span>
    <center style="margin-top:20px">
        <div class="row" style="width:100%; font-weight:;text-align:left;margin-bottom:10px;padding:0">
        <div class="col-md-6"  style="font-weight:600;font-size:16px;margin:0;padding:0;  color:rgb(80,80,100); ">
              <div class="row" style="margin-bottom:10px">
                       <div class="col-md-5">DATE DE CREATION </div> 
                      <div class="col-md-5">: <?=$dtn=strftime('%d-%m-%Y',strtotime($dtt)) ?> </div>
               </div>
              
        </div>
        <div class="col-md-6"  style="text-align:right">
                <button onclick="location.href='rapport/pdf_bon.php?id_bon=<?=$id?>'"class="btn btn-primary" style="margin-right:10px"><i class="fa fa-download" aria-hidden="true"></i></button>
                <button class="btn btn-danger" style="margin-right:10px" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-trash" aria-hidden="true"></i></button>
        </div>
         
        </div>

        <div class="row entete" style="">
            <div class="col-md-1">N°</div>
            <div class="col-md-2">NATURE</div>
            <div class="col-md-2">MARQUE</div>
            <div class="col-md-2">DESIGNATION</div>
            <div class="col-md-2">REFERENCE</div>
            <div class="col-md-2">COULEUR</div>
            <div class="col-md-1">QUANTITE</div>
        
        </div>

        <div  class="liste_element row"   v-for="el in element">
            <div class="col-md-1">{{el.i}}</div>
            <div class="col-md-2">{{el.nature}}</div>
            <div class="col-md-2">{{el.marque}}</div>
            <div class="col-md-2">{{el.ref1}}</div>
            <div class="col-md-2">{{el.ref2}}</div>
            <div class="col-md-2">{{el.detail}}</div>
            <div class="col-md-1">{{el.qtt}}</div>
        
        </div>
        <div  class="entete row"   >
            <div class="col-md-11">TOTAL</div>
            <div class="col-md-1"><?=$qtt_total?></div>
        
        </div><br><br>


</center>
    </div>


</div>
</div><br><br>
<style>
.entete div{
    font-size:16px;
    font-weight:700;
    border: solid 1px rgb(220,220,220);
    color:rgb(80,80,100);
    line-height:40px
}
.liste_element div{
    border: solid 1px rgb(230,230,230);
    line-height:40px;
}
.entete div{ margin:0px;padding:0px;}
</style>
<script>
var app = new Vue({
    el: "#app",
    data: {
    element : [   <?php              $i=0;   $req21 = $bdd->prepare('SELECT * FROM bons_element  where id_bons=?');
                                        $req21->execute(array($id));
                                        while(  $pp=$req21->fetch()){ $i=$i+1;

                                            $req22 = $bdd->prepare('SELECT * FROM cartouche where id = ? order by id ');
                                            $req22->execute(array($pp['id_produit']));
                                            while(  $info_element=$req22->fetch()){
                                        
                                      ?>
                                            {
                                            id:"<?=$pp['id']?>",
                                            id_bon:"<?=$pp['id_bons']?>",
                                            qtt:"<?=$pp['qtt']?>",
                                            qtt_total:"<?=$qtt_total?>",
                                            i:"<?=$i?>",
                                            nature:"cartouche",
                                            marque:"<?=$info_element['marque']?>",
                                            ref1:"<?=$info_element['ref1']?>",
                                            ref2:"<?=$info_element['ref2']?>",
                                            detail:"<?=$info_element['couleur']?>",
                                            },

                                  <?php  } }?>  ],
    
    },
    computed: {
       
    }, 
    methods:{
     
    }
    
})
</script>

