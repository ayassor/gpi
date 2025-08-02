<center>  <div class="row" style="width:100%;background:white;padding:0px;margin-left:10px;">
                 <div class="col-md-6">  
                     <button style="margin-top:10px;margin-bottom:20px;margin-left:10px;float:left;margin-right:10px" class="btn btn-primary" v-on:click="supprimer(-1)">Ajouter </button>
                 
                     <button class="btn btn-success" style="margin-right:10px;float:left;margin-top:10px;">Filttre avancé</button>
                 
                     <button class="btn btn-danger flex" style="margin-top:10px;float:left">Générer etat</button>
                 </div>
                 <div class="col-md-6" style="padding:0px">
                        <div style="margin-top:10px;margin-bottom:20px" class="flex">
                                <input v-model="searchkey"  style="width:95%" class="form-control" placeholder="recherche">
                            </div>
                 </div>
             </div>
    </center>     
              
                <div style="width:100%;margin-left:10px;overflow:hidden;overflow-y:auto;max-height:85vh;border:;
                box-shadow:1px 5px 25px rgb(200,200,250);background:white">
                        <div class="row entete_liste bg-dark" >
                           <div class="col-md-1 flex" style="padding-left:25px">N°</div>
                            <div class="col-md-1 flex">Marque</div>
                            <div class="col-md-2 flex">Référence</div>
                            <div class="col-md-2 flex">Code</div>
                            <div class="col-md-2 flex">Type</div>
                            <div class="col-md-1 flex">Couleur</div>
                            <div class="col-md-1 flex">Quantité</div>
                            <div class="col-md-2 flex">Action</div>
                        </div>

                        <div class="row liste"  v-for="mg in filteredList">
                            <div class="col-md-1 flex">{{ mg.i }}</div>
                            <div class="col-md-1 flex">{{mg.marque}}</div>
                            <div class="col-md-2 flex">{{mg.ref1}}</div>
                            <div class="col-md-2 flex">{{mg.ref2}}</div>
                            <div class="col-md-2 flex" v-if="mg.type == 1" >Couleur</div>
                            <div class="col-md-2 flex" v-if="mg.type == 2" >Blanc&Noir</div>
                            <div class="col-md-1 flex">{{mg.couleur}}</div>
                            <div class="col-md-1 flex">{{ mg.stock }}</div>
                            <div class="col-md-2 flex" ><button class="btn btn-primary" v-on:click="supprimer(mg.id, mg.img, mg.img2, mg.marque, mg.ref1, mg.ref2, mg.type, mg.couleur, mg.stock, mg.future_sup, mg.imprimante1 , mg.imprimante2 , mg.imprimante3 , mg.imprimante4 )" style="margin-right:5px" ><i class="fa fa-eye" aria-hidden="true"></i> </button>
                            <buttom class="btn btn-warning" v-on:click="supprimer(-5, mg.id, mg.img2, mg.marque, mg.ref1, mg.ref2, mg.type, mg.couleur, mg.stock, mg.future_sup, mg.imprimante1 , mg.imprimante2 , mg.imprimante3 , mg.imprimante4 )" ><i class="fa fa-sign-out" aria-hidden="true"></i> </button></div>
                        </div>
            </div>