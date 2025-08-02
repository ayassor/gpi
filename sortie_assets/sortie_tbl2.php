                      
            <center><h2>tableau récapitulatif de <?=$dt1?> à <?=$dt2?> </h2></center>
            <?php 
            $req_20 = $bdd->prepare('SELECT * FROM sortie INNER JOIN cartouche ON sortie.id_produit = cartouche.id where date_sortie >= ? and date_sortie <= ? ');
            $req_20->execute(array($dt1,$dt2));

            ?>
                
      
                  <table id="table_id" class="display">
                          <thead>
                              <tr>
                                  <th>N°</th>
                                  <th>Imprimantes</th>
                                  <th>Cartouche</th>
                                  <th>Désignation</th>
                                  <th>Sorties</th>
                              </tr>
                          </thead>
                          <tbody>
                          <?php  while($p=$req_20->fetch()){ ?>
                                  <tr>
                                      <td><?=$i?></td>
                                      <td><?=$p['id']?></td>
                                      <td><?=$p['ref1']?></td>
                                      <td><?=$p['ref2']?></td>
                                      <td><?=$p['nombre']?></td>
                                  </tr>
                          <?php }?>
                          </tbody>
                      </table>
                      
