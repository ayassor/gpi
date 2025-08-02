
<div style="width:100%;height:100%"  v-if="sup[sup.length - 1] == NULL && aff == 0">
<center>  <div class="row" style="width:97%;margin-top:12px;margin-bottom:12px">
                 <div class="col-md-1 flex">  
                   
                 <button class="btn btn-primary" v-on:click="supprimer(-2)" > Créer</button>

                 </div>
                 <div class="col-md-1 flex">
                 <span  style="font-weight:600;margin-right:15px;font-size:20px">FILITRE </span>
                 </div>
                 <div class="col-md-5 flex">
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
                <div style= "width:97%;margin-left:;overflow:hidden;border:;
                box-shadow:1px 1px 15px rgb(200,200,250);background:white">
                        <div class="row entete_liste bg-dark" style="margin:0px;width:100%;overflow-y:scroll;">
                        
                            <div class="col-md-2 flex">N°</div>
                            <div class="col-md-3 flex">DATE_CREATION</div>
                            <div class="col-md-3 flex">N° BON</div>
                            <div class="col-md-3 flex">NBR_ARTICLES</div>
                            <div class="col-md-1 flex">ACTION</div>
                        </div>

                <div style="overflow-y:scroll;max-height:calc(100vh - 220px );padding-right:0px" >
                        <div class="row liste " style="width:100%;margin:0px" v-for="mg in filteredList">
                             <div class="col-md-2 flex">{{mg.i}}</div>
                            <div class="col-md-3 flex">{{mg.date_creation2}}</div>
                            <div class="col-md-3 flex ">{{mg.serie}}</div>
                            <div class="col-md-3 flex">{{mg.quantite}}</div>
                            <div class="col-md-1 flex"> 
                                <button class="btn btn-primary" v-bind:onclick="mg.link1" style="margin-right:8px"><i class="fa fa-info-circle" aria-hidden="true"></i></button>
                                <button v-bind:onclick="mg.link2"class="btn btn-warning" style="margin-right:8px"><i class="fa fa-download" aria-hidden="true"></i></button>
                            </div>
                        </div> </div>
                        <div class="row entete_liste " style="margin:0px;padding:0;width:100% ;overflow-y:scroll;font-family:georgia, Brush Script Std, cursive;border:solid 2px rgb(220,220,220)">
                           <div class="col-md-11 flex" style="padding-left:;color:rgba(50,50,70,.9)">Nombre d'éléments dans le tableau</div>
                            <div class="col-md-1 bg-dark flex">{{filteredList.length}}</div>
                         </div>

           

</div>
</div>

</div>