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

          <div class="row header_connexion_page">
              <div class="col-md-6" id="header_connexion_page_part1">
                      <h2><strong>R-Logistic</strong></h2>
              </div>
              <div class="col-md-6" id="header_connexion_page_part2">
                    <i class="fa fa-user" aria-hidden="true" style="color:white;"></i> <a>connexion</a> 
              </div>            
          </div>
        
     <!-------------------------------------------formulaire de connexion------------------------------------------------->
            <div style="width:100%;" align="center">
            
            <div id="formulaire"align="left" >
               <div style="width:100%;text-align:center"><h1><strong>CONNEXION</strong></h1></div>
            <form>
                    <div class="form-group">
                        <label for="exampleInputEmail1"><strong>ID:</strong></label>
                        <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        <small id="emailHelp" class="form-text text-muted">...</small>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1"><strong>Mot De Passe<strong></label>
                        <input type="password" class="form-control" id="exampleInputPassword1">
                    </div>
            <button type="submit" class="btn btn-primary">connexion</button>
            <a href="dashboard.php"><strong>GO</strong></a>
            </form>

            </div>
            </div> 
    <!---------------------------------------fin du formulaire de connexion------------------------------------------------->





  <style>
  .header_connexion_page{
      background-color:black;
      width:100%;
      margin-bottom:40px;
  }
  #header_connexion_page_part1{
      text-align:left;
      font-family:;
      color:rgb(240,240,240);
  }
  #header_connexion_page_part2{
      text-align:right;
      font-family:;
      color:white;
      font-size:22px;
  }
  #formulaire{
    width:470px;
    height:400px;
    border:solid 1px gray;
    padding:15px ;
    border-radius:15px;
    box-shadow:1px 8px 8px gray;
  }
  

  </style>





        <!-- jQuery first, then Popper.js, then Bootstrap JS ----->
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    </body>
</html>


















