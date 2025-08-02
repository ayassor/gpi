<div  class="col-md-8" style="padding:2px;padding-left:15px" >




            <center>  <div  style="width:100%;background:white;padding:0px;margin-left:10px;">
                  
          
                                    <div style="margin-top:10px;margin-bottom:20px" class="row">
                                   
                                      <div class="col-md-1 flex">  
                                               <i class="fa fa-chevron-circle-left"  v-on:click="fermer()" aria-hidden="true"></i>
                                     </div>
                                      <div class="col-md-6 "> 
                                                 <input v-model="searchkey2"  style="width:95%" class="form-control" placeholder="recherche">
                                        </div> 
                                      </div>
                        </div>
                </center>     
                        
                          <div style="width:100%;overflow:hidden;overflow-y:scroll;max-height:80vh;">
                                <div class="row entete_liste2 " style="margin:0;margin-left:10px;width:98%;">
                                       <div class="col-md-2 flex" >N°</div>
                                        <div class="col-md-3 flex">DESIGNATION</div>
                                        <div class="col-md-2 flex">REFERENCE</div>
                                        <div class="col-md-2 flex">TYPE</div>
                                        <div class="col-md-2 flex">COULEUR</div>
                                        <div class="col-md-1 flex">ACTION</div>
                                    </div>
                           </div>
                            <div style="width:100%;overflow:hidden;overflow-y:scroll;max-height:80vh;">
                                    <div style="width:98%;margin-left:10px;background:white" class="row liste2"  v-for="mg2, id in filteredList2" v-bind:key="mg2.id">
                                        <div class="col-md-2 flex">{{ id }}</div>
                                        <div class="col-md-3 flex">{{mg2.ref1}}</div>
                                        <div class="col-md-2 flex">{{mg2.ref2}}</div>
                                        <div class="col-md-2 flex" v-if="mg2.type == 1" >Couleur</div>
                                        <div class="col-md-2 flex" v-if="mg2.type == 2" >Blanc&Noir</div>
                                        <div class="col-md-2 flex">{{mg2.couleur}}</div>
                                        <div class="col-md-1 flex" v-on:click="addtolist(mg2,id)" ></button>
                                        <i class="fa fa-plus-circle" aria-hidden="true"></i> </div>
                                    </div>
                        </div>
</div>




<div class="col-md-4 bg-dark" style="background:;height:calc(100vh - 50px);box-shadow:1px 1px 5px rgb(80,80,150);overflow:hidden">
                <form method="POST">               
                     <div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
                                     <div class="row container-fluid" style="margin-top:10px;margin-bottom:5px;">
                                            <div class="col-md-10 " style="color:white;font-size:18px;font-weight:600">
                                                    <input type="number" name="facture" min="0" placeholder="N°Facture" required class="form-control"/>

                                            </div>
                                    
                                            <div class="col-md-2"  >
                                                    <input type="number" v-model="nb" min="0"  class="form-control"/>
            
                                            </div>
                                     </div>              </div>
                                     <center style=" font-weight:bold;color:white;font-family:georgia, Brush Script Std, cursive;font-size:16px ">  Liste des Entrées ( {{list.length}} Elements )</center>

                                    
                                    
       
<center>
             <div style="width:90%">
                   <div class="test1" style="width:100%;overflow:hidden;overflow-y:scroll;max-height:80vh;">
                            <div class="row entete_liste3" style="border-bottom:solid 1px gray">
                                    <div class="col-md-1 flex">N°</div>
                                    <div class="col-md-4 flex">Designation</div>
                                    <div class="col-md-2 flex">Couleur</div>
                                    <div class="col-md-3 flex">Quantité</div>
                                    <div class="col-md-2 flex">Action</div>
                            </div>
                    </div>
            
                    <div class="test2" style="width:100%;overflow:hidden;overflow-y:scroll;max-height:65vh;">
                            <div class="row liste3"   v-for="li, id in list" v-bind:key="li.id">
                                <div class="col-md-1 flex">{{id}}</div>
                                <div class="col-md-4 flex">{{li.ref1}} {{li.ref2}}</div>
                                <div class="col-md-2 flex">{{li.couleur}}</div>
                                <div class="col-md-3 flex">
                                     <input type="hidden"  name="nb" v-bind:value="list.length">
                                     <input type="hidden"  name="id_produit[]" v-bind:value="li.id">
                                     <input value="0" type="number" name="quantitee[]" v-bind:value="nb" class="form-control"> 
                               </div>
                                <div class="col-md-2 flex" v-on:click="deletinlist(li,id)"><i class="fa fa-minus-circle"   aria-hidden="true"></i></div>
                            </div>
                     </div>
                           <center v-if="list.length == 0" style="color:white;margin-top:30px;font-weight:600">
                                Aucun élément sélectionné !
                            </center>

                            <center v-if="list.length > 0">
                                <button type="submit" class="btn btn-primary" style="margin-top:25px">Enregistrer</button>
                            </center>
                     </form>

             </div>
</center>
                      
</div>

</div>

