<div v-if="sup[sup.length - 1] == -2" style="background:white;width:100%;height:calc(100vh - 50px);box-shadow:1px 1px 20px rgba(80,80,150,.2);">
                                
                                <div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
                                        <div class="col-md-10" style="padding-left:20px;padding-top:10px;font-weight:bold;color:rgb(100,100,120);font-size:18px;font-family:georgia, Brush Script Std, cursive ">
                                        FORMULAIRE DE MODIFICATION 
                                        </div>
                                        <div class="col-md-2" style="padding:0px">
                                            <button style="float:right;border-radius:0px" v-on:click="fermer()"  class="btn btn-light"><i class="fa fa-chevron-circle-right" style="font-size:26px" aria-hidden="true"></i></button>
                                        </div>
                                </div>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group" style="padding:20px">
                                    <input class="form-control" type="hidden" name="id_mode" v-bind:value="id[ref.length - 1]"></input>

                                     <label>Référence</label>
                                     <input class="form-control" name="ref_mode" v-bind:value="ref[ref.length - 1]"></input>
                            
                                     <label>Type</label>
                                     <select name="type_mode" class="form-control">
                                         
                                                <option value=" ">{{type[type.length - 1]}}</option>
                                                <option value="1">Blanc&Noir</option>
                                                <option value="2">Couleur</option>
                                       
                                     </select>

                                     <label>Qantité</label>
                                     <input name="quantite_mode" v-bind:value="nbr[nbr.length - 1]" class="form-control"></input>

                                     <label>Cartouche</label>
                                     <select name="car_mode" required class="form-control" style="margin-bottom:10px">
                                              <option>Sélectionnez la cartouche</option>
                                        <?php $request = $bdd->prepare("SELECT * FROM cartouche where statut = ? ");
                                               $request->execute(array(1)); $verif_vew="";
                                               while($var=$request->fetch()){
                                                   if($var['ref1'] ==  $verif_vew ){
                                                       
                                                    }else{
                                                   ?>
                                                <option><?=$var['ref1']?></option>
                                        <?php }  $verif_vew=$var['ref1'];
                                         } ?>       
                                     </select>

                                     <label >Voulez-vous modifier l'image ?</label>
                                                 <select class="form-control" v-model="set">
                                                     <option value="1">Non</<option>
                                                     <option value="2">Oui</<option>
                                                 <select>
                                                 
                                                 <label v-if="set == 2">Sélectionnez une image</label>
                                                                                                  
                                                 <input v-if="set == 2" type="file" value="set"  accept="image/png, image/jpeg" name="image_mode"  class="form-control">


                                      

                                     <button class="btn btn-primary" type="submit" style="margin-top:70px;float:right;margin-right:20px">Enregistrer</button>
                            </div>
                                 

                        </form>


            </div>