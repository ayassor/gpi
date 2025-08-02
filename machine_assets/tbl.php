
     <div style="width:100vw;background: ;margin:0;padding:0" class="flex">
      <div style="width:95%"> 
             <div class="row">
                 <div class="col-md-1">
                 <?php  if($_SESSION['statut'] == 1) { ?>  
                     <button style="margin-top:10px;margin-bottom:20px;margin-left:10px" class="btn btn-primary" v-on:click="supprimer(-1)">Ajouter </button>
                 <?php }else{ ?>
                    <button style="margin-top:10px;margin-bottom:20px;margin-left:10px;cursor:not-allowed" class="btn btn-primary" >Ajouter </button>
                    <?php } ?>
                 </div>
                 <div class="col-md-11">
                        <div style="margin-top:10px;margin-bottom:20px" class="flex">
                                <input v-model="searchkey"  style="width:95%" class="form-control" placeholder="recherche">
                            </div>
                 </div>
             </div>
              
              
                <div style="width:;margin-left:;overflow:hidden;border:;box-shadow:;background:white">
                      <div class="row entete_liste  bg-dark" style="margin:0px;width:100%;overflow-y:scroll; color: ;height:35px">
                            <div class="col-md-2 dark flex">N°</div>
                            <div class="col-md-5">MODEL</div>
                            <div class="col-md-2 flex">TYPE</div>
                            <div class="col-md-2 flex">QUANTITE</div>
                            <div class="col-md-1 flex">ACTION</div>
                        </div>
                        <div style="overflow-x:hidden;overflow-y:scroll;max-height:calc(100vh - 240px );padding-right:0px" >
                        <div class="row liste"  v-for="mg in filteredList" style="margin:0;border-left:none">
                            <div class="col-md-2 flex">{{ mg.i }}</div>
                            <div class="col-md-5" style="padding-left:15px">{{ mg.ref }}</div>
                            <div class="col-md-2 flex" style="padding-left:15px">{{ mg.type }}</div>
                            <div class="col-md-2 flex">{{ mg.quantité }}</div>
                            <div class="col-md-1 flex" >

                            <button class="btn btn-primary" href="#" v-on:click="supprimer(5,mg)" style="margin-right:5px"><i class="fa fa-info-circle" aria-hidden="true"></i>
                            <?php  if($_SESSION['statut'] == 1) { ?>  
                                <button v-on:click="supprimer(-2,mg)" class="btn btn-warning" style="margin-right:5px"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                            <?php }else{ ?>
                                <button class="btn btn-warning" style="margin-right:5px;cursor:not-allowed"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                            <?php } ?>
                             </div>
                        </div>
                       </div>
                       <div class="row entete_liste " style="margin:0px;padding:0;width:100% ;overflow-y:scroll;font-family:georgia, Brush Script Std, cursive;border:solid 2px rgb(220,220,220)">
                           <div class="col-md-11 flex" style="padding-left:;color:rgba(50,50,70,.9)">Nombre d'éléments dans le tableau</div>
                            <div class="col-md-1 bg-dark flex">{{filteredList.length}}</div>
                </div>
            </div>
           
         </div></div>