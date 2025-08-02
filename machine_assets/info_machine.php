<div v-if="sup[sup.length - 1] > 1" style="background:white;width:100%;height:calc(100vh - 50px);box-shadow:1px 1px 10px rgb(80,80,150);padding-left:5px;font-family:georgia, Brush Script Std, cursive;font-size:17px ">

<div class="row" style="width:100%;background-color: ;margin:0px;padding:0px">
        <div class="col-md-6" style="padding:0px">
                <div class="cercle" style="background-color:black"></div><div class="cercle" style="background-color:yellow"></div>
                <div class="cercle" style="background-color:red"></div> <div class="cercle" style="background-color:cyan"></div>
        </div>
        <div class="col-md-6" style="padding:0px">
            <button style="float:right;border-radius:0px" v-on:click="fermer()"  class="btn btn-light"><i class="fa fa-chevron-circle-right" style="font-size:26px" aria-hidden="true"></i></button>
        </div>
</div>

                                   <transition name="gl2" >
                                            <div class="alert alert-warning alert-dismissible fade show"  v-if="del[del.length - 1] > 0 "role="alert">
                                                    <strong><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></strong> Êtes-vous sûr de vouloir supprimer cette machine ?    <span style="cursor:pointer;font-weight:600" v-bind:onclick="fs[fs.length - 1]" href="#" >OUI</span>
                                                    <button type="button" class="close" v-on:click="dt(0)">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                            </div>  
                                    </transition>   

<img v-bind:src="im[im.length - 1]"  style="margin-top:50px;width:200px;height:200px">



<p style="margin-left:10px;margin-top:10px"><span style="font-weight:bold"> REF:</span> {{ref[ref.length - 1]}} </p>

<p style="margin-left:10px;width:95%; "> <span style="font-weight:bold">Type:</span> {{type[ref.length - 1]}} </p>  

<p style="margin-left:10px;margin-top:15px"><span style="font-weight:bold">Nbre:</span> {{nbr[ref.length - 1]}}  </p>

<p style="margin-left:10px"><span style="font-weight:bold">Cartouche :</span> {{car1[car1.length - 1]}} 
<div class="flex" style="width:100%">
<?php  if($_SESSION['statut'] == 1) { ?>  
          <div >
              <button class="btn btn-primary" v-on:click="supprimer(-2,mg)" style="float:left;margin-right:10px">Modifier</button>
              <button class="btn btn-danger" style="float:left;margin-right:" v-on:click="dt(id[id.length - 1], machine )" >Supprimer</button> 
          </div>
<?php  }else{ ?>
        <div >
              <button class="btn btn-primary" style="float:left;margin-right:10px;cursor:not-allowed">Modifier</button>
              <button class="btn btn-danger" style="float:left;cursor:not-allowed"  >Supprimer</button> 
          </div>
<?php  } ?>
</div>
    
</div> 