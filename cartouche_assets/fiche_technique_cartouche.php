<div v-if="sup[sup.length - 1] > 0" style="background:white;width:100%;height:calc(100vh - 50px);box-shadow:1px 1px 10px rgb(80,80,150);padding-left:5px;font-family:georgia, Brush Script Std, cursive;font-size:17px ">

<div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
                                                    <div class="col-md-10" style="padding-left:20px;padding-top:10px;font-weight:bold;color:rgb(100,100,120);font-size:16px;">
                                                    FICHE D'INFORMATION 
                                                    </div>
                                                    <div class="col-md-2" style="padding:0px">
                                                    <button style="float:right;border-radius:0px" v-on:click="fermer()"  class="btn btn-light" ><i class="fa fa-chevron-circle-right" style="font-size:26px" aria-hidden="true"></i></button>
                                                    </div>
  </div>

                    
                                     <transition name="gl2">
                                            <div class="alert alert-warning alert-dismissible fade show" v-if="del[del.length - 1] != 0" role="alert" style="">
                                                    <strong><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></strong>Êtes-vous sûr de vouloir supprimer ce model cartouche du système ?    <button class="btn btn-danger flex" style="height:25px;width:35px;font-size:14px;font-weight:600"  v-bind:onclick="fs[fs.length - 1]" href="#" >OUI</button>
                                                    <button type="button" class="close" v-on:click="deletfonction(0)">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                            </div>  
                                    </transition>   

                  <img v-bind:src="im[im.length - 1]" style="margin-top:50px;width:250px;hight:120px">

                  <div v-if="type[type.length - 1] == 1">
                       <div class="cercle" style="background-color:black"></div><div class="cercle" style="background-color:yellow"></div>
                       <div class="cercle" style="background-color:red"></div> <div class="cercle" style="background-color:cyan"></div>
                       <br><br>
                  </div>
                  <div v-if="type[type.length - 1] == 2">
                       <div class="cercle" style="background-color:black"></div><br><br>
                  </div>


                     <p style="margin-left:10px;margin-top:10px"><span style="font-weight:bold"> Marque:</span> {{marque[marque.length - 1]}}</p>
                    
                     <p style="margin-left:10px;margin-top:10px"><span style="font-weight:bold"> Désignation:</span> {{marque[marque.length - 1]}} {{ref1[ref1.length - 1]}}</p>
                    
                    <p style="margin-left:10px;width:95%; "> <span style="font-weight:bold">Référence:</span> {{ref2[ref2.length - 1]}}</p>  

                    <p style="margin-left:10px;margin-top:10px" v-if="type[type.length - 1] == 1"><span style="font-weight:bold" > Type:</span> Couleur </p>

                    <p style="margin-left:10px;margin-top:10px"v-if="type[type.length - 1] == 2" ><span style="font-weight:bold" > Type:</span> Blanc & Noir </p>

                    <p style="margin-left:10px;margin-top:10px"><span style="font-weight:bold">Couleur: </span> {{couleur[couleur.length - 1]}} </p>

                    <p style="margin-left:10px;margin-top:10px"><span style="font-weight:bold"> Stock: </span> {{stock[stock.length - 1]}} Unitée(s)</p>

                    <p style="margin-left:10px;margin-top:10px"><span style="font-weight:bold"> Imprimante(s): {{machine[machine.length - 1]}} </p>

                    <div class="flex" style="width:100%">
                    <?php  if($_SESSION['statut'] == 1) { ?>
                              <div >
                                  <button class="btn btn-primary" style="float:left;margin-right:10px" v-on:click="supprimer(-3)" >Modifier</button>
                                  <button class="btn btn-danger" style="float:left;margin-right:" v-on:click="deletfonction(sup[sup.length - 1], fs[fs.length - 1] )" >Supprimer</button>
                              </div>

                    <?php }else{?>
                            <div>
                                  <button class="btn btn-primary" style="float:left;margin-right:10px;cursor:not-allowed">Modifier</button>
                                  <button class="btn btn-danger" style="float:left;cursor:not-allowed"  >Supprimer</button>
                              </div>
                    <?php }?>
                    </div>
                        
                    </div> 
  
       </div>