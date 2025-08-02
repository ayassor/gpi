<?php   session_start();
 include("user_verify.php");
 
 ?>

<div style="width:100vw;height:50px" class="flex bg-dark">
        <div>
            <ul class="list">
                <li><a  id="dashboard" href="dashboard.php">TABLEAU DE BORD</a></li> 
                <li><a href="cartouches.php" id="cartouche">CONSOMMABLES</a></li> 
                <li><a id="machine" href="machine.php">MACHINES</a></li> 
                <li><a id="demande" href="demande.php">DEMANDES</a></li> 
                <li><a id="bons" href="bons.php">BONS DE COMMANDE</a></li> 
                <li><a id="approvisionnement" href="approvisionnement.php">APPROVISIONNEMENT</a></li> 
                <li><a id="sortie" href="sortie.php">SORTIES</a></li> 
            </ul>
        </div>
        <span class="connexion" onclick="aff()" ><i class="fa fa-user-circle" aria-hidden="true"></i>  <?=$_SESSION['compte']?> </span>

        <div id="modal_acount">
            <div style="width:100%;height:20px"><button style="float:right;font-weight:800;color:rgb(150,100,100)" onclick="hidd()" class="btn">X</button></div>
            <div ><a id="journal" href="moncompte.php"> <i class="fa fa-user-circle" aria-hidden="true"></i> Mon compte</a></div>
            <div ><a id="journal" href="autrescomptes.php"> <i class="fa fa-users" aria-hidden="true"></i>
 autres Comptes</a></div>
 
            <div><a href="deconnexion.php" ><i class="fa fa-sign-out" aria-hidden="true"></i> Deconnexion</a> </div>

        </div>
</div>

<style>
    .connexion{
        position:absolute;
         top:12px;
         right:15px;
         color:white;
         cursor:pointer;
    }
    .connexion:hover{
        color:rgb(180,180,240);
    }
  
    #modal_acount{
        position:absolute;
         top:45px;
         right:15px;
         background:white;
         width:200px;
         box-shadow:1px 1px 35px rgba(20,20,70,.2);
         z-index:1000;
         padding :25px;
         border-radius:5px;
         font-weight:600;
         display:none;
         animation:acount .6s both;
         padding-top:5px;
         padding-right:5px;
    }
    #modal_acount div:nth-child(2){
         margin-bottom:8px;
    }
    #modal_acount div:nth-child(3){
         margin-bottom:5px;
    }
    #modal_acount div:nth-child(4){
         padding-top:3px;
    }
    #modal_acount div:nth-child(2) a{
        color:rgb(100,100,100);
       
    }
    #modal_acount div:nth-child(2) a:hover{
        color:blue;
        text-decoration:none
    }
    #modal_acount div:nth-child(3) a{
        color:rgb(100,100,100);
        padding-bottom:7px;
    }

    #modal_acount div:nth-child(3) a:hover{
        color:blue;
        text-decoration:none
    }
    #modal_acount div:nth-child(4){
         padding-top:5px;
        margin-top:2px
    }
    #modal_acount div:nth-child(4) a{
        width : 100%;
        border-top : solid 1px rgb(20,20,50);
       
    }
    #modal_acount div:nth-child(4) a:hover{
        width : 100%;
        border-top : solid 1px rgb(20,20,50);
        text-decoration:none
       
    }
    .list  {
        list-style:none;
         
    }
    .list li{
        float:left;
        margin-right:25px;
        
    }
    .list li a{
        color:white;
        font-size:16px;
        font-weight:700;
         
        
    }
    .list li a:hover{
        text-decoration: none;
        color:rgb(223, 116, 116);
        transition: ease-in-out .2s;
    }
    @keyframes acount {
   0% {
       transform: translatey(-40px);
       opacity: 0;
   }

   100% {
       transform: translatey(0px)
   
   }

}
.flex {
        display: flex;
        align-items: center;
        justify-content: center
    }


</style>

<script>

function aff() {
  var div = document.getElementById("modal_acount");
 
    div.style.display = "block";
  
}

function hidd() {
  var div = document.getElementById("modal_acount");
 
    div.style.display = "none";
  
}

    </script> 

<?php include("annimation.php") ?>