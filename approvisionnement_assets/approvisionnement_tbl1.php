<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Paramettres du rapport</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
              <form method="GET">
                  <label>Nom du rapport</label>
                  <input name="name_rapport" class="form-control" placeholder="EX:Rapport des sortie du mois de ..."></input>
                  <label>Début</label>
                  <input name="dt_debut" class="form-control" type="date" required></input>
                  <label> Fin</label>
                  <input name="dt_fin" class="form-control" type="date" required>

                 <input style="float:right;margin-top:25px" type="submit"  class="btn btn-dark" value="générer" >
      </div>
      <div class="modal-footer">
        
        
      </form>
      </div>
    </div>
  </div>
</div>


<?php if ($notif == 2 ){?>
                <div class="notif flex">
                    L'enrégistrement a été éffectué avec succès <i class="fa fa-check-circle" style="margin-left:5px" aria-hidden="true"></i>
                </div>
            <?php }  ?>
               


<center>  <div class="row" style="width:97%;margin-top:12px;margin-bottom:12px">
                 <div class="col-md-1 flex">  
                 
                     <button type="button" class="btn btn-primary" v-on:click="supprimer(-2)" style="font-weight:600"> Nouveau </button> 
                 </div>
                 <div class="col-md-1 flex">  
                 
                     <button type="button" class="btn btn-light" style="border:solid 2px rgb(40,40,40)" data-toggle="modal" data-target="#exampleModal"style="font-weight:600"> rapport </button> 
                 </div>
                 <div class="col-md-1 flex">
                       <span  style="font-weight:600;margin-right:15px;font-size:20px">FILITRE </span>
                 </div>
                 <div class="col-md-4 flex">
                    <div style="width:95%">
                          <div style="" class="flex">
                                 <i class="fa fa-filter" aria-hidden="true"></i><span style="font-weight:600;margin-left:5px;margin-right:5px;font-size:18px"> Mois  </span>
                                <input v-model="searchkey" type="month"  style="width:95%" class="form-control" placeholder="recherche">
                            </div>
                    </div>
                 </div>
                 <div class="col-md-5 flex">
                     <div style="width:95%">
                        <div style="" class="flex">
                        <i class="fa fa-filter" aria-hidden="true"></i><span style="font-weight:600;margin-left:5px;margin-right:5px;font-size:18px"> Jour  </span>
                            <input v-model="searchkey" type="date"  style="width:95%" class="form-control" placeholder="recherche">
                        </div>

                      </div>
                 </div>
             </div>
    </center>     
    <div class="flex">
                <div style="width:97%;margin-left:;overflow:hidden;border:;
                box-shadow:1px 1px 15px rgb(200,200,250);background:white">
                        <div class="row entete_liste bg-dark" style="margin:0px;width:100%;overflow-y:scroll;  font-family:georgia, Brush Script Std, cursive;">
                        
                           <div class="col-md-2 flex">DATE</div>
                           <div class="col-md-2 flex">N°FACTURE</div>
                            <div class="col-md-2 flex">DESIGNATION</div>
                            <div class="col-md-2 flex">REFERENCE</div>
                            <div class="col-md-2 flex">TYPE</div>
                            <div class="col-md-1 flex">COULEUR</div>
                            <div class="col-md-1 flex">QANTITE</div>
                   
                        </div>

                <div style="overflow-y:scroll;max-height:calc(100vh - 220px );padding-right:0px" >
                        <div class="row liste" style="width:100%;margin:0px" v-for="mg in filteredList">
                            <div class="col-md-2 flex">{{mg.date2}}</div>
                            <div class="col-md-2 flex ">{{mg.num_appro}}</div>
                            <div class="col-md-2 flex">{{mg.marque}}{{mg.ref1}}</div>
                            <div class="col-md-2 flex">{{mg.ref2}}</div>
                            <div class="col-md-2 flex" v-if="mg.type == 1" >Couleur</div>
                            <div class="col-md-2 flex" v-if="mg.type == 2" >Blanc&Noir</div>
                            <div class="col-md-1 flex">{{mg.couleur}}</div>
                            <div class="col-md-1 flex">{{ mg.nombre}}</div>
                            
                            <input type="hidden" v-model="nbr" value="10" > 
                        </div>
</div>
                        <div class="row entete_liste " style="margin:0px;width:100%;overflow-y:;">
                        
                        <div class="col-md-11 flex" style="padding-left:;color:rgba(50,50,70,.9)">Nombre d'éléments dans le tableau</div>
                            <div class="col-md-1 bg-dark flex">{{filteredList.length}}</div>
                     </div>
            </div>
</div>
 