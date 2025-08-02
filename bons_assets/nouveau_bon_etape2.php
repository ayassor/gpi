

<div style="width:100%;height:100%"  v-if="aff == 1 && sup[sup.length - 1] != -2 && sup[sup.length - 1] != -3">

      <center style="font-size:22px;font-weight:700;padding:10px">CREATION D'UN BON</center>

    
      <center>
          <div style="width:20vw;">
                <div class="row" style="width:100%;padding:0;margin:0;font-weight:600;font-size:18px">
                    <div class="col-md-6">Etape1</div>
                    <div class="col-md-6">Etape2</div>
                </div>
                <div class="row" style="width:100%;height:10px;background-color: ;padding:0;margin:0">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div style="width:70%;height:100%;" class="bg-primary"></div>
                    </div>
                </div>
              
          </div>
      </center>
      <div class="flex" style="width:100%;padding-top:20px "> 
               <div style="height:70vh;width:70vw;box-shadow:1px 1px 25px rgb(220,220,240);border-radius:5px;background:white">
                    <center style="font-weight:700;font-size:18px;padding:20px"> CONFIGURATION DES QUANTITES </center>
                    
                    
                    
                     <form method="POST"> 

                    <div style="width:100%;height:" class="flex">   
                          <div style="width:90%"> 

                                <div class="row" style="margin-bottom:5px">
                         
                                            <div class="col-md-5" style="font-weight:700;color:rgb(50,50,70)">{{cartouche.length}} Elémént(s)</div>
                                            <div class="col-md-4" style="text-align:right;font-weight:600;color:rgb(50,50,70);font-size:16px">
                                                   
                                            </div>
                                            <div class="col-md-2 " style="padding-left:30">
                                                    <input style="width:70%;font-weight:700;color:rgb(50,50,70)" type="number"  @min="es"  class="form-control"  v-model="es"> 
                                            </div>
                                            <div class="col-md-1"></div>
                       
                                </div>
                              
                                <div class="row entete_liste_commande " >
                                
                                     <div class="col-md-1 flex">N°</div>
                                    <div class="col-md-2 flex">REFERENCE</div>
                                    <div class="col-md-2 flex">CODE</div>
                                    <div class="col-md-2 flex">COULEUR</div>
                                    <div class="col-md-2 flex">ACTUEL</div>
                                    <div class="col-md-2 flex">COMMANDE</div>
                                    <div class="col-md-1 flex">ACTION</div>
                                </div>
                    
                                <div style="width:100%;height:43vh;overflow-y:scroll">
  
                                    <div class="row liste_commande " style="margin:0px;width:100%" v-for="car, id in cartouche" v-bind:key="car.id">
                                    
                               
                                        <div class="col-md-1 flex">{{car.i}}</div>
                                        <div class="col-md-2 flex">{{car.ref1}}</div>
                                        <div class="col-md-2 flex">{{car.ref2}}</div>
                                        <div class="col-md-2 flex">{{car.couleur}}</div>
                                        <div class="col-md-2 flex">{{car.qtt}} </div>
                                        <div class="col-md-2 flex"> 
                                                    <input type="hidden" name="nb" v-bind:value="cartouche.length">
                                                    <input type="hidden" name="id_element[]" v-bind:value="car.id">
                                                    <input class="form-control" name="qtt[]" style="width:50%"  v-bind:value="es">
                                        </div>
                                
                                        <div class="col-md-1 flex"><div class="btn-sup flex" v-on:click="eject(id)"  ><i class="fa fa-minus-circle" aria-hidden="true"></i></div></div>
                                 </div>
                                </div>  
                           
                                   
                                      
                           </div>
                                
                    </div>

                           <center style="margin-top:10px">   
                             <div class="btn btn-secondary" v-on:click="supprimer(-2)" >Retour </div> 
                            <button class="btn btn-primary"   type="submit" >terminer </button>   </center>
            

                   </form>
            </div>
      </div>



</div>

