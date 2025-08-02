

<!-- Modal1 -->
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modification</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div> 
      <form method="POST">
      <div class="modal-body">
       
                <label>Nouveau nom d'utilisateur</label>
                <input name="name" value="<?=$nom?>" class="form-control">
        
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Modifier</button>
      </div></form>
    </div>
  </div>
</div>





<!-- Modal2 -->
<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modification du mot de passe</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST">
      <div class="modal-body">
                
                <label>Ancien mot de passe</label>
                <input name="mdpa" class="form-control">
       
                <label>Nouveau mot de passe</label>
                <input name="mdp1" class="form-control">
               
                <label>Confirmation du mot de passe</label>
                <input name="mdp2" class="form-control">
        
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Modifier</button>
      </div></form>
    </div>
  </div>
</div>






<!-- Modal3 -->
<div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modifier votre direction</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST">
      <div class="modal-body">
                
                <label>Sélectionnez votre direction</label>
                <select name="direction" class="form-control">
                      <option><?=$direction?></option>
                      <option>DFC</option>
                      <option>DARH</option>
                      <option>DT</option>
                      <option>DM</option>
                      <option>DCGIS</option>
                      <option>DP</option>
                      <option>DEB</option>
                      <option>DAP</option>
                </select>
       
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Modifier</button>
      </div></form>
    </div>
  </div>
</div>




<!-- Modal4 -->
<div class="modal fade" id="exampleModal4" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modifier imprimante</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST">
      <div class="modal-body">
                
                <label>Sélectionnez votre imprimante</label>
                <select name="imprimante" class="form-control">
                    
                      <?php $request = $bdd->prepare("SELECT * FROM imprimante where statut = ? and car1 != ?");
                                               $request->execute(array(1,0));
                                               while($var=$request->fetch()){ ?>
                                                <option value="<?=$var['id']?>"><?=$var['ref']?></option>
                      <?php } ?>  
                </select>
       
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Modifier</button>
      </div></form>
    </div>
  </div>
</div>





<!-- Modal5 -->
<div class="modal fade" id="exampleModal5" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Demande de cartouche(s)</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST">
      <div class="modal-body" style="padding:0" >
                    
                        <div class="row" style="color:white;width:100%;font-weight:700;margin:0;padding:0">
                            <?php
                            while ($car = $request3->fetch()) {

                            ?>
                                <div class="col-md-12" style="margin:0;padding:5px">
                                    <div class="row " style="border-radius:5px;width:100%;margin:0;padding:0;background:<?php include('color.php') ?>">
                                        <div class="col-md-6 flex"><?= $car['ref1'] . " " . $car['couleur'] ?></div>
                                        <input type="hidden" name="car[]" value="<?= $car['id']?>">
                                        <input type="hidden" name="imp" value="<?= $user_imprimante?>">
                                        <div class="col-md-6"><input type="number" name="qtt[]" min="0" max="5" style="font-weight:600;font-size:16px" class="form-control" value="1"></div>
                                    </div>
                                </div>

                            <?php } ?>
                        </div>
                    </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">valider</button>
      </div></form>
    </div>
  </div>
</div>
