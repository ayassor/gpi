
 <div class="col-md-3 menu_gauche"  >                      
        
        <div   style="font-size:25px;font-weight:600;font-family:Berlin Sans FB Demi, Brush Script Std, cursive;margin-top:10px;margin-bottom:20px"><i class="fa fa-user-circle" aria-hidden="true"></i><a href="#" style="color:rgb(80,80,120)"  v-on:click="aff(2)"> Compte </a></div>

        <div  style="font-size:30px;font-weight:600;font-family:Berlin Sans FB Demi, Brush Script Std, cursive;;margin-bottom:20px"><i class="fa fa-list-alt" aria-hidden="true"></i> <a href="#"  v-on:click="aff(1)">Journal </a>   </div>

        <div class="fixed-bottom" style="font-size:25px;font-weight:600;font-family:Berlin Sans FB Demi, Brush Script Std, cursive;color:rgb(80,80,120);border-top:solid 1px;margin-bottom:10vh;margin-left:30px;width:20vw;background:rgb(220,220,250);"> <i class="fa fa-sign-out" aria-hidden="true"></i>  déconnexion </div>


        <div  style="background:white;border-radius:7px;margin-top:50px;padding:10px;height:240px" >
            
            <div   style="margin-bottom:10px;font-size:22px;font-weight:700;color:rgb(100,100,100)" class="affichage_doux"> <i class="fa fa-filter" aria-hidden="true"></i> FILTRE : </div> 

            <span   style="font-weight:700;font-size:18px;margin-bottom:10px;color:rgb(150,150,220)" class="affichage_doux"> >>Par Mois  </span>
            <input  v-model="searchkey" type="month"  style="width:95%;margin-bottom:20px;" class="form-control affichage_doux" placeholder="recherche">

            <span   style="font-weight:700;margin-left:5px;margin-right:5px;font-size:18px" class="affichage_doux"> >>Par Jour  </span>
            <input   v-model="searchkey" type="date"  style="width:95%" class="form-control  affichage_doux" placeholder="recherche"><br>
  </div>


</div>




<div class="col-md-9" style="padding:0;overflow:scroll;height:100vh;  scroll-behavior: smooth;padding:0"> 
         

  <div   style="width:100%;margin-left:;overflow:hidden;overflow-y:auto;border:;;animation: arr .8s both;padding-top:5px;
                                background:white;">
                                        <div class="row entete_liste" style="overflow-y:scroll;background:;" >
                                            <div class="col-md-2 flex" >Date & Heure</div>
                                            <div class="col-md-2 flex">Titre</div>
                                            <div class="col-md-6 " style="padding-left:12px">Détail</div>
                                            <div class="col-md-2 flex">Compte</div>

                                        </div>
                                        <div style="max-height:calc(100vh - 110px);overflow-y:scroll;overflow-x:hidden">
                                            <div class="row liste"  v-for="mg in filteredList">
                                                <div class="col-md-2 flex">{{ mg.date }}</div>
                                                <div class="col-md-2 flex">{{mg.titre}}</div>
                                                <div class="col-md-6 ">{{mg.détail}}</div>
                                                <div class="col-md-2 flex">admin</div>
                                            </div>
                                       </div>
                               </div> 




</div>
