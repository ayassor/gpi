



<center>  <div class="row" style="width:95%">
                 <div class="col-md-2">  
                 <?php  if($_SESSION['statut'] == 1) { ?>
                     <button style="margin-top:10px;margin-bottom:20px;margin-left:10px;float:left;margin-right:10px" class="btn btn-primary" v-on:click="supprimer(-1)">Ajouter </button>
                 <?php }else{ ?>
                    <button style="margin-top:10px;margin-bottom:20px;margin-left:10px;float:left;margin-right:10px;cursor:not-allowed" class="btn btn-primary" >Ajouter </button>
                  <?php } ?>
                     <button type="button" class="btn btn-light" style="margin-top:10px;margin-bottom:20px;margin-left:10px;float:left;margin-right:10px;border:solid 2px rgb(40,40,40)" onclick="location.href='rapport/etat_consommables.php'" style="font-weight:600"> ETAT </button> 
                 </div>
                 <div class="col-md-2" style="margin-top:10px;margin-bottom:20px;">
                 <img style="width:40px;height:40px;float:left" src="img/stock-out (1).png">
                 <input v-model="lim"  style="width:70%" class="form-control" type="number" value="0"></div>
                 <div class="col-md-8">
                        <div style="margin-top:10px;margin-bottom:20px" class="flex">
                                <input v-model="searchkey"  style="width:95%" class="form-control" placeholder="recherche">
                            </div>
                 </div>
             </div>
    </center>     
    <div class="flex">
                <div style="width:96%;margin-left:;overflow:hidden;border:;
                box-shadow:1px 1px 15px rgb(200,200,250);background:white">
                        <div class="row entete_liste bg-dark" style="margin:0px;width:100%;overflow-y:scroll; ">
                           <div class="col-md-1 flex" style="padding-left:25px">N°</div>
                            <div class="col-md-3 flex">DESIGNATION</div>
                            <div class="col-md-2 flex">REFERENCE</div>
                            <div class="col-md-2 flex">TYPE</div>
                            <div class="col-md-2 flex">COULEUR</div>
                            <div class="col-md-1 flex">QUANTITE</div>
                            <div class="col-md-1 flex">ACTION</div>
                        </div>
                <div style="overflow-y:scroll;max-height:calc(100vh - 240px );padding-right:0px;width:100%" >
                        <div class="row liste"  style="width:100%;margin:0px;" v-for="mg in filteredList">
                            <div class="col-md-1 flex" style="border-left:none;background:rgb(240,200,200);" v-if="mg.stock <= lim" >{{ mg.i }}</div>
                            <div class="col-md-1 flex" style="border-left:none;" v-else >{{ mg.i }}</div>

                            <div class="col-md-3 flex" style="background:rgb(240,200,200);" v-if=" mg.stock <= lim" >{{mg.marque}} {{mg.ref1}}</div>
                            <div class="col-md-3 flex"   v-else >{{mg.marque}} {{mg.ref1}}</div>

                            <div class="col-md-2 flex" style="background:rgb(240,200,200);" v-if="mg.stock <= lim">{{mg.ref2}}</div>
                            <div class="col-md-2 flex" v-else>{{mg.ref2}}</div>

                            <div class="col-md-2 flex "  style="background:rgb(240,200,200);"  v-if="mg.type == 1 && mg.stock <= lim" >Couleur</div>
                            <div class="col-md-2 flex " v-if="mg.type == 1 && mg.stock > lim" >Couleur</div>

                            <div class="col-md-2 flex" style="background:rgb(240,200,200);" v-if="mg.type == 2 && mg.stock <= lim" >Blanc&Noir</div>
                            <div class="col-md-2 flex" v-if="mg.type == 2 && mg.stock > lim" >Blanc&Noir</div>

                            <div class="col-md-2 flex"  style="background:rgb(240,200,200);" v-if="mg.stock <= lim">{{mg.couleur}}</div>
                            <div class="col-md-2 flex" v-else>{{mg.couleur}}</div>

                            <div class="col-md-1 flex" style="background:rgb(240,200,200);" v-if="mg.stock <= lim">{{ mg.stock }}</div>
                            <div class="col-md-1 flex"  v-else>{{ mg.stock }}</div>

                            <div class="col-md-1 flex" v-if="mg.stock <= lim" style="background:rgb(240,200,200);">
                               <button class="btn btn-primary" v-on:click="supprimer(mg.id, mg.img, mg.img2, mg.marque, mg.ref1, mg.ref2, mg.type, mg.couleur, mg.stock, mg.future_sup , mg.machine)" style="margin-right:5px" ><i class="fa fa-info-circle" aria-hidden="true"></i> </button>
                               <buttom class="btn btn-warning" v-on:click="supprimer(-5, mg.id, mg.img2, mg.marque, mg.ref1, mg.ref2, mg.type, mg.couleur, mg.stock, mg.future_sup,  )" ><i class="fa fa-sign-out" aria-hidden="true"></i> </button>
                            </div>
                            
                            <div class="col-md-1 flex" v-if="mg.stock > lim" >
                               <button class="btn btn-primary" v-on:click="supprimer(mg.id, mg.img, mg.img2, mg.marque, mg.ref1, mg.ref2, mg.type, mg.couleur, mg.stock, mg.future_sup , mg.machine)" style="margin-right:5px" ><i class="fa fa-info-circle" aria-hidden="true"></i> </button>
                               <buttom class="btn btn-warning" v-on:click="supprimer(-5, mg.id, mg.img2, mg.marque, mg.ref1, mg.ref2, mg.type, mg.couleur, mg.stock, mg.future_sup,  )" ><i class="fa fa-sign-out" aria-hidden="true"></i> </button>
                            </div>
                            
                        </div>


                            
                             
               </div>
               <div class="row entete_liste " style="margin:0px;padding:0;width:100% ;overflow-y:scroll;font-family:georgia, Brush Script Std, cursive;border:solid 2px rgb(220,220,220)">
                           <div class="col-md-11 flex" style="padding-left:;color:rgba(50,50,70,.9)">Nombre d'éléments dans le tableau</div>
                            <div class="col-md-1 bg-dark flex">{{filteredList.length}}</div>
                </div>
            </div> 
</div>