
                        <div v-if="sup[sup.length - 1] == -1" style="background:white;width:100%;height:calc(100vh - 50px);box-shadow:1px 1px 5px rgb(80,80,150);overflow:hidden">
                                
                                            <div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
                                                    <div class="col-md-10" style="padding-left:20px;padding-top:10px;font-weight:bold;color:rgb(100,100,120);font-size:16px;font-family:georgia, Brush Script Std, cursive ">
                                                    FORMULAIRE D’ENREGISTREMENT 
                                                    </div>
                                                    <div class="col-md-2" style="padding:0px">
                                                    <button style="float:right;border-radius:0px" v-on:click="fermer()"  class="btn btn-light" ><i class="fa fa-chevron-circle-right" style="font-size:26px" aria-hidden="true"></i></button>
                                                    </div>
                                            </div>
                             <div style="width:100%;height:calc(100vh - 100px);overflow:auto">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="form-group form1" style="padding:20px">

                                                <div class="row"  >
                                                    <div class="col-md-6"> 
                                                          <label>Marque </label>
                                                          <input class="form-control" name="marque" placeholder="Ex: Hp" required ></input>
                                                    </div>
                                                    <div class="col-md-6">
                                                          <label>Désignation</label>
                                                          <input class="form-control" name="ref1" placeholder="Ex: 85A" required></input>
                                                    </div>
                                                </div>
                                                <div class="row" >
                                                    <div class="col-md-6">
                                                         <label>Référence</label>
                                                         <input class="form-control" name="ref2" placeholder="Ex: CE285A" required></input>
                                                    </div>
                                                    <div class="col-md-6">
                                                    <label>Type</label>
                                                        <select name="type" class="form-control" required>
                                                            <option value="1">Couleur</option>
                                                            <option value="2">Blanc&Noire</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                 
                                                 <div class="row">
                                                     <div class="col-md-6">
                                                         <label>Couleur</label>
                                                         <select class="form-control" name="couleur" required>
                                                             <option>Noir</option>
                                                             <option>Jaune</option>
                                                             <option>Rouge</option>
                                                             <option>Bleu</option>
                                                         </select>
                                                     </div>
                                                     <div class="col-md-6">
                                                          <label>Stock</label>
                                                          <input name="stock" class="form-control" type="number" required></input>
                                                     </div>
                                                 </div>
                                                 
                                                 
                                                 <label>Sélectionnez une image</label>
                                                 <input type="file" name="image" required class="form-control">


                                      
 
                                                 <button class="btn btn-primary" type="submit" style="margin-top:70px;float:right;margin-right:20px;margin-bottom:20px">Enregistrer</button>
                                        </div>
                                             

                                   </form>
 </div>  </div>