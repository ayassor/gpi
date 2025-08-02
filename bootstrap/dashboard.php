<!doctype html>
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
          
    <div class="dashboard_page">    
         <div style="width:95%;height:95%;background-color:white;padding:20px">
            <h2><strong><i class="fa fa-tachometer" aria-hidden="true"></i> Tableau De Bord</strong> </h1><hr style="color:rgba(20,20,50,.9)" />
             <div class="row">
                 <div class="col-md-6">
                        <div class="dashboard_elements">
                        <i class="fa fa-users" aria-hidden="true">Employés</i>

                        <p ><a href="#"> liste des employées</a>/<a href="#"> informations relatives a chaque enployé</a>
                        /<a href="#"> presense</a>/<a href="#">missions</a>
                        </p>
                        <p>
                        <strong>Nbr:</strong>136 / <strong>presence:</strong>110
                        </p>
                        <button class="btn btn-secondary">acceder au données</button>
                        </p>
                        </div>
                 </div>
                 <div class="col-md-6">
                        <div class="dashboard_elements">
                        <i class="fa fa-wrench" aria-hidden="true">configuration</i>
                              <p ><a href="#"> liste des employées</a>/<a href="#"> informations relatives a chaque enployé</a>
                              /<a href="#"> presense</a>/<a href="#">missions</a>
                              </p>
                              <p>
                              <strong>Nbr:</strong>136 / <strong>presence:</strong>110
                              </p>
                              <button class="btn btn-secondary">acceder au données</button><a href="config.php">GO</a>
                              </p>

                        </div>
                 </div>
                 </div>
                 <br><br>
            <div class="row">
                 <div class="col-md-6">
                        <div class="dashboard_elements">
                        <i class="fa fa-graduation-cap" aria-hidden="true">stagieres</i>
                              <p ><a href="#"> liste des employées</a>/<a href="#"> informations relatives a chaque enployé</a>
                              /<a href="#"> presense</a>/<a href="#">missions</a>
                              </p>
                              <p>
                              <strong>Nbr:</strong>136 / <strong>presence:</strong>110
                              </p>
                              <button class="btn btn-secondary">acceder au données</button>
                              </p>
                        </div>
                 </div>
                 <div class="col-md-6">
                    <div class="dashboard_elements">
                    <i class="fa fa-briefcase" aria-hidden="true">departement</i>
                          <p ><a href="#"> liste des employées</a>/<a href="#"> informations relatives a chaque enployé</a>
                              /<a href="#"> presense</a>/<a href="#">missions</a>
                              </p>
                              <p>
                              <strong>Nbr:</strong>136 / <strong>presence:</strong>110
                              </p>
                              <button class="btn btn-secondary">acceder au données</button>
                              </p>
                  </div>
              </div>    
                 </div>
             </div>
         </div>
    </div>
<style>
nav ul li .a1{
  color:cyan;
  background:#1e1e1e;
  border-left-color:cyan;
  text-decoration:none;
}
.row .col-md-6 {
  display:flex;
  align-items:center;
  justify-content:center;
}
.dashboard_elements{
  height:170px;
  width:80%;
  background-color:rgba(20,20,50,.3);
  box-shadow:1px 5px 5px rgba(20,20,50,.4);
  border-top:solid 7px  rgba(20,20,60,.6);
  text-align:left;
  padding:5px
}
.dashboard_page{
  width:(100vw);
  text-align:center;
  background-color:rgba(0,0,0,.2);
  height:500px;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
.dashboard_elements .fa{
  color:rgba(20,20,60,.6);
  font-size:26px
}
.dashboard_elements a{
  color:rgba(20,20,150,.99);
  font-size:12px
}
.dashboard_elements p{
  color:rgba(20,20,150,.99);
  font-size:18px}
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
