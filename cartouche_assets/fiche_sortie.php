
<div v-if="sup[sup.length - 1] == -5" style="background:white;width:100%;height:calc(100vh - 50px);box-shadow:1px 1px 5px rgb(80,80,150);overflow:hidden">
                     <div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
                                    <div class="col-md-10" style="padding-left:20px;padding-top:10px;font-weight:bold;color:rgb(100,100,120);font-size:16px;font-family:georgia, Brush Script Std, cursive ">
                                    Fiche de sortie
                                    </div>
                                    <div class="col-md-2" style="padding:0px">
                                    <button style="float:right;border-radius:0px" v-on:click="fermer()"  class="btn btn-light" ><i class="fa fa-chevron-circle-right" style="font-size:26px" aria-hidden="true"></i></button>
                                    </div>
                    </div>


                    <form method="POST">
                         <div class="form-group form1" style="padding:20px">
                                <div class="row">
                                             <input name="id_produit" type="hidden" v-bind:value="im[im.length - 1]" >
                                    <div class="col-md-6">
                                            <label>Référence</label>
                                            <input class="form-control" type="text" disabled="disabled" v-bind:value="ref1[ref1.length - 1]"> 
                                    </div>
                                    <div class="col-md-6">
                                            <label>Code</label>
                                            <input class="form-control" disabled="disabled" v-bind:value="ref2[ref2.length - 1]"/> 
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                            <label>Type</label>
                                            <input v-if="type[type.length - 1] == 2" class="form-control" disabled="disabled" value="Blanc & Noir">
                                            <input v-if="type[type.length - 1] == 1" class="form-control" disabled="disabled" value="Couleur">
                                    </div>
                                    <div class="col-md-6">
                                            <label>Couleur</label>
                                            <input  class="form-control" disabled="disabled" v-bind:value="couleur[couleur.length - 1]">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                            <label>Direction</label>
                                            <input name="direction" required class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                            <label>Nom du receveur</label>
                                            <input name="receveur" required class="form-control">
                                    </div>
                                 </div>

                                   <center style="margin-top:15px">
                                    <div class="row " style="width:100px;color:;  font-size:22px;font-family:georgia, Brush Script Std, cursive;">
                                                      <div class="col-md-4" v-if="nb > 1"><i class="fa fa-minus-circle" aria-hidden="true" style="color:;cursor:pointer" v-on:click="minus()"></i></div>
                                                      <div class="col-md-4" v-if="nb <= 1"><i class="fa fa-minus-circle" style="color:gray" aria-hidden="true"  ></i></div>
                                                      <div class="col-md-4"> {{nb}} </div>
                                                      <div class="col-md-4" v-if="nb < stock[stock.length - 1]"><i class="fa fa-plus-circle" aria-hidden="true" style="color:;cursor:pointer" v-on:click="plus()"></i></div>
                                                      <div class="col-md-4" v-if="nb >= stock[stock.length - 1] "><i class="fa fa-plus-circle" style="color:gray" aria-hidden="true"></i></div>
                                                      <input type="hidden" name="nombre" v-bind:value="nb">
                                     </div>
                                     </center>
                                   
                               

                         </div>

                         <button class="btn btn-primary" type="submit" style="margin-top:70px;float:right;margin-right:20px;margin-bottom:20px">valider</button>
                    </form>
</div>