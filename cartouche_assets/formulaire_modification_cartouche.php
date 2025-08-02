
                        <div v-if="sup[sup.length - 1] == -3" style="background:white;width:100%;height:calc(100vh - 50px);box-shadow:1px 1px 5px rgb(80,80,150);overflow:hidden">
                                
                                            <div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
                                                    <div class="col-md-10" style="padding-left:20px;padding-top:10px;font-weight:bold;color:rgb(100,100,120);font-size:16px;font-family:georgia, Brush Script Std, cursive ">
                                                    FORMULAIRE DE MODIFICATION 
                                                    </div>
                                                    <div class="col-md-2" style="padding:0px">
                                                    <button style="float:right;border-radius:0px" v-on:click="fermer()"  class="btn btn-light" ><i class="fa fa-chevron-circle-right" style="font-size:26px" aria-hidden="true"></i></button>
                                                    </div>
                                            </div>
                             <div style="width:100%;height:calc(100vh - 100px);overflow:auto">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="form-group form2" style="padding:20px">
                                         
                                        <input type="hidden" name="id" v-bind:value="sup[sup.length - 2]" />

                                                <div class="row"  >
                                                    <div class="col-md-6"> 
                                                          <label>Marque </label>
                                                          <input class="form-control" name="marque_mode" v-bind:value="marque[marque.length - 2]" required ></input>
                                                    </div>
                                                    <div class="col-md-6">
                                                          <label>Désignation</label>
                                                          <input class="form-control" name="ref1_mode" v-bind:value="ref1[ref1.length - 2]" required></input>
                                                    </div>
                                                </div>
                                                <div class="row" >
                                                    <div class="col-md-6">
                                                         <label>Référence</label>
                                                         <input class="form-control" name="ref2_mode" v-bind:value="ref2[ref2.length - 2]" required></input>
                                                    </div>
                                                    <div class="col-md-6">
                                                    <label>Type</label>
                                                        <select name="type_mode" class="form-control" v-bind:value="type[type.length - 2]" required>
                                                            <option value="1">Couleur</option>
                                                            <option value="2">Blanc&Noire</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                 
                                                 <div class="row">
                                                     <div class="col-md-6">
                                                         <label>Couleur</label>
                                                         <select class="form-control" name="couleur_mode" v-bind:value="couleur[couleur.length - 2]" required>
                                                             <option>Noir</option>
                                                             <option>Jaune</option>
                                                             <option>Rouge</option>
                                                             <option>Bleu</option>
                                                         </select>
                                                     </div>
                                                     <div class="col-md-6">
                                                          <label>Stock</label>
                                                          <input name="stock_mode" class="form-control" type="number" v-bind:value="stock[stock.length - 2]" required></input>
                                                     </div>
                                                 </div>
                                                  
                                                 <label >Voulez-vous modifier l'image ?</label>
                                                 <select class="form-control" v-model="set">
                                                     <option value="1">Non</<option>
                                                     <option value="2">Oui</<option>
                                                 <select>
                                                 
                                                 <label>Sélectionnez une image</label>
                                                 
                                                 <input type="hidden" name="hold_img" v-bind:value="im2[im2.length - 2]" />
                                                 
                                                 <input v-if="set == 2" type="file" value="set"  accept="image/png, image/jpeg" name="image_mode"  class="form-control">



 
                                                 <button class="btn btn-primary" type="submit" style="margin-top:70px;float:right;margin-right:20px;margin-bottom:20px">Modifier</button>
                                        </div>
                                             

                                   </form>
 </div>  </div>