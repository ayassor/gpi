<div style="width:100%;height:100%"  v-if=" sup[sup.length - 1] == -3">

      <center style="font-size:22px;font-weight:700;padding:10px">CREATION D'UN BON</center>

    
      <center>
          <div style="width:30vw;">
                <div class="row" style="width:100%;padding:0;margin:0;font-weight:600;font-size:18px">
                    <div class="col-md-4">Etape1</div>
                    <div class="col-md-4">Etape2</div>
                    <div class="col-md-4">Etape3</div>
                </div>
                <div class="row" style="width:100%;height:10px;background-color: ;padding:0;margin:0">
                    <div class="col-md-4"></div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <div class="bg-primary" style="width:70%;height:100%;"></div>
                    </div>
                   
                </div>
              
          </div>
      </center>
      <div class="flex" style="width:100%;padding-top:20px "> 
               <div style="height:70vh;width:70vw;box-shadow:1px 1px 15px rgb(200,200,240);border-radius:5px;background:white">
                    <center style="font-weight:700;font-size:18px;padding:20px"> FINALISATION </center>
                    
                    
                     <div class="row">
                         <div class="col-md-4"></div>
                         <div class="col-md-4"></div>
                         <div class="col-md-4">
                                   <div class="row">
                                       <div class="col-md-6">modif</div>
                                       <div class="col-md-4">
                                               <input class="form-control" v-model="fn"> 
                                       </div>
                                   </div>
                         </div>
                     </div>
                     <form method="POST"> 

                    <div style="width:100%;height:" class="flex">   
                          <div style="width:90%"> 
                              
                                <div class="row entete_liste_commande " >
                                
                                     <div class="col-md-2 flex">N°</div>
                                    <div class="col-md-2 flex">REFERENCE</div>
                                    <div class="col-md-2 flex">CODE</div>
                                    <div class="col-md-2 flex">COULEUR</div>
                                    <div class="col-md-2 flex">COMMANDE</div>
                                    <div class="col-md-2 flex">ACTION</div>
                                </div>
                                <div style="width:100%;height:40vh;overflow-y:scroll">
                                    <div class="row liste_commande " style="margin:0px;width:100%" v-for="car in cartouche">
                                        
                                        <div class="col-md-2 flex">{{car.i}}</div>
                                        <div class="col-md-2 flex">{{car.ref1}}</div>
                                        <div class="col-md-2 flex">{{car.ref2}}</div>
                                        <div class="col-md-2 flex">{{car.couleur}}</div>
                                        <div class="col-md-2 flex">
                                                   
                                                    <input type="hidden" name="nb" v-bind:value="car.i">
                                                    <input type="hidden" name="id_element[]" v-bind:value="car.id">
                                                    <input class="form-control" name="qtt[]" style="width:50%"  v-bind:value="es">

                                        </div>
                                        <div class="col-md-2 flex">X</div>
                                    </div>
                                </div>


                                      
                           </div>
                                
                    </div>

                           <center style="margin-top:10px">   <div class="btn btn-secondary" v-on:click="supprimer(-4)" >Retour </div> 
                            <button class="btn btn-primary" type="submit" >Terminer </button>  </center>

                   </form>
            </div>
      </div>



</div>