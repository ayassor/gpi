<div v-if="sup[sup.length - 1] == -1" style="background:white;width:100%;height:calc(100vh - 50px);box-shadow:1px 1px 20px rgba(80,80,150,.2);font-family:georgia, Brush Script Std, cursive;">
                                
                                <div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
                                        <div class="col-md-10" style="padding-left:20px;padding-top:10px;font-weight:bold;color:rgb(100,100,120);font-size:18px;font-family:georgia, Brush Script Std, cursive ">
                                        FORMULAIRE D’ENREGISTREMENT 
                                        </div>
                                        <div class="col-md-2" style="padding:0px">
                                            <button style="float:right;border-radius:0px" v-on:click="fermer()"  class="btn btn-light" ><i class="fa fa-chevron-circle-right" style="font-size:26px" aria-hidden="true"></i></button>
                                        </div>
                                </div>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group" style="padding:20px">
                                     <label style="margin-top:10px">MODEL</label>
                                     <input required class="form-control" name="ref"></input>
                            
                                 <label style="margin-top:10px" >Sélectionnez le type</label>   
                                        <select class="form-control" name="type">
                                            <option value="1">Blanc&Noir</option>
                                            <option value="2">Couleur</option>
                                        </select>
                                      
                         
                                     

                                     <label style="margin-top:10px">EN STOCK</label>
                                     <input name="quantite" required type="number" class="form-control"></input>

                                     <label >Sélectionnez une image</label>
                                     <input type="file" name="fichier" class="form-control"/>

                                     <label style="margin-top:18px" >Sélectionnez la désignation de cartouche </label>


                                     <select name="car" required class="form-control" style="margin-bottom:10px">
                                              <option>Sélectionnez la cartouche</option>
                                              <?php $request = $bdd->prepare("SELECT * FROM cartouche where statut = ? order by ref1 ");
                                               $request->execute(array(1)); $verif_vew="";
                                               while($var=$request->fetch()){
                                                   if($var['ref1'] ==  $verif_vew ){
                                                       
                                                    }else{
                                                   ?>
                                                <option><?=$var['ref1']?></option>
                                        <?php }  $verif_vew=$var['ref1'];
                                         } ?>     
                                     </select>

                                   
                                     <button class="btn btn-primary" required type="submit" style="margin-top:70px;float:right;margin-right:20px">Enregistrer</button>
                            </div>
                                 

                        </form>


            </div>
          
               