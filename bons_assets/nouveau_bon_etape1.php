<div style="width:100%;height:100%; color:rgb(70,70,70)"  v-if="sup[sup.length - 1] == -2">

      <center style="font-size:22px;font-weight:700;padding:10px">CREATION D'UN BON</center>

    
      <center>
          <div style="width:20vw;">
                <div class="row" style="width:100%;padding:0;margin:0;font-weight:600;font-size:18px">
                    <div class="col-md-6">Etape1</div>
                    <div class="col-md-6">Etape2</div>
                </div>
                <div class="row" style="width:100%;height:10px;background-color: ;padding:0;margin:0">
                    <div class="col-md-6">
                              <div class="bg-primary" style="width:70%;height:100%"></div>
                    </div>
                    <div class="col-md-6"></div>

                </div>
              
          </div>
      </center>
      <div class="flex" style="width:100%;padding-top:20px "> 
               <div style="height:60vh;width:50vw;box-shadow:1px 1px 25px rgb(220,220,240);border-radius:5px;background:white">
                    <center style="font-weight:700;font-size:18px;padding:20px; font-family:georgia, Brush Script Std, cursive;"> CONFIGUREZ DES REGLES DE FILTRE</center> 
                     <form method="POST"> 

                    <div style="width:100%;height:" class="flex">   
                          <div style="width:70%"> 
                          
                                       <center style="margin:20px;font-weight:600; font-family:georgia, Brush Script Std, cursive;">MARQUE</center>

                                            <select class="form-control" nom="marque" >
                                                    <option>Tous</option>
                                                    <option>Hp</option>
                                            </select>
                          
                                        <center style="margin:20px;font-weight:600; font-family:georgia, Brush Script Std, cursive;">TYPE</center>

                                        <select class="form-control"  name="type_cartouche" >
                                                <option value="0">Tous</option>
                                                <option value="1">Couleur</option>
                                                <option value="2">Blanc_noir</option>
                                        </select>

                                        <center style="margin:20px;font-weight:600; font-family:georgia, Brush Script Std, cursive;" name="quantité" > Condition (stock < = ?)</center>
                                      
                                          
                                            <input class="form-control" required name="max" value="" type="number" placeholder="?">
                                          
                           </div>
                                
                    </div>

                           <center style="margin-top:30px">   <button class="btn btn-danger" onclick="location.href='bons.php'" >annuler </button> 
                            <button class="btn btn-primary" type="submit" >suivant </button>  </center>

                   </form>
            </div>
      </div>



</div>