<?php   
$notif=0;

    if(isset($_POST['compte'] ))  
    {
        $compte=htmlspecialchars($_POST['compte']);
        $utilisateur=htmlspecialchars($_POST['utilisateur']);
        $pass1=htmlspecialchars($_POST['pass1']);
        $pass2=htmlspecialchars($_POST['pass2']);
        $droit=htmlspecialchars($_POST['droit']);

        $select = $bdd->prepare("SELECT * FROM user WHERE compte = ? and statut =? ");
        $select->execute(array($compte , 1));
        $use= $select->fetch();
        if($use) {

            $notif=6;
           
         }else{

                if($pass1 == $pass2){  
                    $pw=password_hash($pass2, PASSWORD_ARGON2I);
                    $request= $bdd->prepare('INSERT INTO user (compte ,utilisateur , pw ,droit) VALUE(?,?,?,?)');
                    $request->execute(array($compte, $utilisateur,$pw, $droit ));
                    $notif=1;
                }else{
                    $notif=2;
                }

         }

        

    }

    if(isset($_POST['id_update'] ))  
    {

        $id_update=htmlspecialchars($_POST['id_update']);
        $compte_update=htmlspecialchars($_POST['compte_update']);
        $utilisateur_update=htmlspecialchars($_POST['utilisateur_update']);
        $droit_update=htmlspecialchars($_POST['droit_update']);

 
             $request= $bdd->prepare('UPDATE user set compte =? ,utilisateur = ? , droit =? where id=?');
             $request->execute(array($compte_update, $utilisateur_update,$droit_update, $id_update ));
             $notif=4;
         

    }

      if(isset($_POST['id_myacount_update'] ))  
      {
          $id_myacount_update=htmlspecialchars($_POST['id_myacount_update']);
          $name_myacount_update=htmlspecialchars($_POST['name_myacount_update']);
          $utilisateur_myacount_update=htmlspecialchars($_POST['utilisateur_myacount_update']);

          $vf = $bdd->prepare("SELECT * FROM user WHERE compte = ? and statut =? ");
          $vf->execute(array($name_myacount_update , 1));
          $us= $vf->fetch();
          if($us) {
                 if($name_myacount_update == $mn['compte']){

                  $reqq= $bdd->prepare('UPDATE user set compte =? ,utilisateur = ?  where id=?');
                  $reqq->execute(array($name_myacount_update, $utilisateur_myacount_update, $id_myacount_update ));
                  $notif=7;
                  
                 }else{
                     $notif=6;
                 }
           }else{

              $reqq= $bdd->prepare('UPDATE user set compte =? ,utilisateur = ?  where id=?');
              $reqq->execute(array($name_myacount_update, $utilisateur_myacount_update, $id_myacount_update ));
              $notif=7;
           }

      }



      if(isset($_POST['id_modif_pw'] ))  
      {
          $id_modif_pw=htmlspecialchars($_POST['id_modif_pw']);
          $last_pw=htmlspecialchars($_POST['last_pw']);
          $pw_update1=htmlspecialchars($_POST['pw_update1']);
          $pw_update2=htmlspecialchars($_POST['pw_update2']);

          if (password_verify( $last_pw, $mn['pw'])){

                  if ($pw_update1 == $pw_update2){
                    
                    $pw=password_hash($pw_update1, PASSWORD_ARGON2I);
                    $reqqs= $bdd->prepare('UPDATE user set pw =?  where id=?');
                    $reqqs->execute(array($pw, $id_modif_pw ));
                    $notif=10;


                  }else{
                          $notif=9;
                  }

          }else{

                $notif=8;

          }
      }

    if(isset($_POST['id_suppr'] ))  
    {
        $id_suppr=htmlspecialchars($_POST['id_suppr']);
       
             $request= $bdd->prepare('UPDATE user set statut =?  where id=?');
             $request->execute(array( 2 , $id_suppr ));
             $notif=5;
         

    }


?>




<!-- Modal création de compte -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600px">création d'un nouveau compte</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <form method="POST">
              <div class="row formulaire">
                  <div class="col-md-6">
                      <label>Compte</label>
                      <input name="compte" class="form-control" required>
                  </div>
                  <div class="col-md-6">
                      <label>Nom & prénom</label>
                      <input name="utilisateur" class="form-control" required >
                  </div>
                  <div class="col-md-6">
                      <label>Mot de passe</label>
                      <input name="pass1" type="password" class="form-control" required>
                  </div>
                  <div class="col-md-6">
                      <label>Confirmation de mot de passe</label>
                      <input name="pass2" type="password" class="form-control" required>
                  </div>
                  <div class="col-md-6">
                      <label>Type de compte</label>
                      <select class="form-control" name="droit" required>
                          <option value="3">Standard</option>
                          <option value="2">Administrateur </option>
                          <option value="1">Super Administrateur </option>
                      </select>
                  </div>
              </div>
              <input style="float:right;margin-top:25px" v-on:click="aff(3)" type="submit"  class="btn btn-primary
              " value="créer" >

          </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>






<!-- Modal modification-->
<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="font-weight600px">Modification du compte</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <form method="POST" class="formulaire_modif">
                      <input type="hidden" v-bind:value="id_acount[id_acount.length - 1]" name="id_update" >
                      <label>Compte</label>
                      <input name="compte_update" class="form-control" v-bind:value="name_acount[name_acount.length - 1]"  required>
                      <label>Utilisateur</label>
                      <input name="utilisateur_update" class="form-control" v-bind:value="user_acount[user_acount.length - 1]" required>
                      <label>Droits</label>
                      <select name="droit_update" class="form-control"   required>
                          <option value="2" v-if="access_acount[access_acount.length - 1] == 'administrateur'" value="2">administrateur</option>
                          <option value="1" v-if="access_acount[access_acount.length - 1] == 'standard'" value="1">standard</option>
                          <option value="1" v-if="access_acount[access_acount.length - 1] == 'administrateur'">standard</option>
                          <option value="2" v-if="access_acount[access_acount.length - 1] == 'standard'">administrateur</option>
                       </select>
                      
                     
               
              <input style="float:right;margin-top:25px" type="submit"  class="btn btn-dark" value="Modifier" >

          </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>





<!-- Modal suppression-->
<div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="font-weight600px">Supprimer le compte</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <form method="POST" class="formulaire_modif">
                      <input type="hidden" v-bind:value="id_acount[id_acount.length - 1]" name="id_suppr" >
                       Voulez-vous réelement supprimer le compte <strong>{{name_acount[name_acount.length - 1]}} ? </strong>
                     
               
              <input style="float:right;margin-top:25px" type="submit"  class="btn btn-danger" value="Oui" >

          </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>








<!-- Modal modifier mon compte-->
<div class="modal fade" id="exampleModal4" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="font-weight600px">Modification</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <form method="POST" class="formulaire_modif">
                      <input type="hidden" value="<?=$_SESSION['id'] ?>"  name="id_myacount_update" >
                      <label>Compte</label>
                      <input name="name_myacount_update" class="form-control" value="<?=$_SESSION['compte']  ?>"  required>
                      <label>Utilisateur</label>
                      <input name="utilisateur_myacount_update" class="form-control"value="<?=$mn['utilisateur']?>" required>
                     
               
              <input style="float:right;margin-top:25px" type="submit"  class="btn btn-primary" value="Modifier" >

          </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>




<!-- Modal modifier mon compte-->
<div class="modal fade" id="exampleModal5" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600px">Modification du mot de passe</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <form method="POST" class="formulaire_modif">
                      <input type="hidden" value="<?=$_SESSION['id'] ?>"  name="id_modif_pw" >
                      <label>Ancien mot de passe</label>
                      <input name="last_pw" class="form-control" value="" type="password"  required>
                      <label>Nouveau mot de passe</label>
                      <input name="pw_update1" class="form-control"value="<?=$mn['utilisateur']?>" type="password"  required>
                      <label>Confirmation du mot de passe</label>
                      <input name="pw_update2" class="form-control"value="<?=$mn['utilisateur']?>" type="password"  required>
                     
               
              <input style="float:right;margin-top:25px" type="submit"  class="btn btn-primary" value="Modifier" >

          </form>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>


<style>
    .formulaire div label{
        margin-top:20px
    }
    .formulaire_modif label{
        margin-left:3px;
        margin-top:10px;
        font-size:18px;
        color:red
    }
    </style>