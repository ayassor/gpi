<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 

$notif=0;
        if(isset($_GET['sup'])){
            $sup=htmlspecialchars($_GET['sup']);
            $rec=$bdd->prepare('UPDATE imprimante SET statut =? WHERE id = ?');
            $rec->execute(array(0,$sup));

            $notif = 1;
        }


    if(isset($_POST['ref'])){
        $ref=htmlspecialchars($_POST['ref']);
        $quantite=htmlspecialchars($_POST['quantite']);
        $type=htmlspecialchars($_POST['type']);
        $actu=date('Y-m-d');
        $car1='';
        $car2='';
        $car3='';
        $car4='';
        $car;
        $carval=htmlspecialchars($_POST['car']);
      
        
                               $request = $bdd->query('SELECT * FROM cartouche where  ref1 LIKE "%'.$carval.'%" ');
                                         $i=1;   while($var=$request->fetch()){
                                                 if($i == 1){
                                                     $car1 = $var['id'];
                                                 }elseif($i == 2){
                                                    $car2 = $var['id'];
                                                }elseif($i == 3){
                                                    $car3 = $var['id'];
                                                }elseif($i == 4){
                                                    $car4 = $var['id'];
                                                 }       
                                                   
                                                   
                                             
                                                   $i=$i+1;
                                }
         $name=$_FILES['fichier']['name'];
        $extension= strrchr($name, ".");
        $file_tmp_name = $_FILES['fichier']['tmp_name'];
        $file_dest = 'files/'.$name;
    
        $extension_autorisation = array('.jpeg', '.JPEG' ,'.jpg', '.JPG' , '.png', '.PNG');
    
        if(in_array($extension,$extension_autorisation)){
           if(move_uploaded_file($file_tmp_name,$file_dest));
           $request_insert=$bdd->prepare('INSERT INTO imprimante ( ref ,quantite,type_imprimante,img,car1,car2,car3,car4  ) VALUES (?,?,?,?,?,?,?,?)');
           $request_insert->execute(array($ref,$quantite,$type , $name , $car1 , $car2 , $car3, $car4));
           $r=1;
        }
        }






        if(isset($_POST['ref_mode'])){
            $id=htmlspecialchars($_POST['id_mode']);
            $ref=htmlspecialchars($_POST['ref_mode']);
            $quantite=htmlspecialchars($_POST['quantite_mode']);
            $type=htmlspecialchars($_POST['type_mode']);
            $actu=date('Y-m-d');
            $car1='';
            $car2='';
            $car3='';
            $car4='';
            $car;
            $carval=htmlspecialchars($_POST['car_mode']);
          
            
                                   $request = $bdd->query('SELECT * FROM cartouche where  ref1 LIKE "%'.$carval.'%" ');
                                             $i=1;   while($var=$request->fetch()){
                                                     if($i == 1){
                                                         $car1 = $var['id'];
                                                     }elseif($i == 2){
                                                        $car2 = $var['id'];
                                                    }elseif($i == 3){
                                                        $car3 = $var['id'];
                                                    }elseif($i == 4){
                                                        $car4 = $var['id'];
                                                     }       
                                                       
                                                       
                                                 
                                                       $i=$i+1;
                                    }
        
            
            if(isset($_FILES['image_mode']['name'])) {

                    $name=$_FILES['image_mode']['name'];
                    $extension= strrchr($name, ".");
                    $file_tmp_name = $_FILES['image_mode']['tmp_name'];
                    $file_dest = 'files/'.$name;
                
                    $extension_autorisation = array('.jpeg', '.JPEG' , '.png', '.PNG');
                
                    if(in_array($extension,$extension_autorisation)){
                    if(move_uploaded_file($file_tmp_name,$file_dest));
                    $request_mode=$bdd->prepare('UPDATE imprimante SET ref=? ,quantite=?,type_imprimante=?,img=?,car1=?,car2=?,car3=?,car4=? where id=? ');
                    $request_mode->execute(array($ref,$quantite,$type , $name , $car1 , $car2 , $car3, $car4 , $id));
                    $r=1;
                    }

                }else{
                    $request_mode=$bdd->prepare('UPDATE imprimante SET ref=? ,quantite=?,type_imprimante=?,car1=?,car2=?,car3=?,car4=? where id=?');
                    $request_mode->execute(array($ref,$quantite,$type , $car1 , $car2 , $car3, $car4 ,$id ));
                }
            }
 
?>
<!DOCTYPE html>
<html>

    <head>
    <link rel="icon"  href="img/stock-market-analysis.png" />
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <script src="js/vue.js"></script>
        <script src="js/jquery.min.js"></script>
        <script src="bootstrap/js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" >
        <link rel="stylesheet" href="css/machines.css" >

    </head>  
                
    <body style="overflow:hidden"> 
        <?php include("menu.php") ?>
        
    <div id="app">
        
         
      
    <?php if ($notif == 2 ){?>
                <div class="notif flex">
                    La sortie a bien été enrégistré <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>
            <?php }elseif($notif == 1 ){  ?>
                <div class="notif flex">
                    La suppression a été éffectué avec success <i class="fa fa-check-circle" aria-hidden="true"></i>
                </div>

            <?php  } ?>



 
        <div v-if="sup[sup.length - 1] > 0 || sup[sup.length - 1] < 0" v-on:click="fermer()"  style="background:rgb(0,0,0,.2);z-index:1000;position:fixed;top:50px;left:0;width:100vw;height:calc(100vh - 50px);animation:flou .5s both" >
       
        </div>
        
        <?php include("machine_assets/tbl.php") ?>


         <div  style="position:fixed;right:0;top:50px;width:30vw;z-index:10000000"  >
               <transition name="gl">
                       
                    <?php include("machine_assets/enregistrement.php") ?>

                    <?php include("machine_assets/modification.php") ?>

                    <?php include("machine_assets/info_machine.php") ?>

                      
                </transition>  
        </div>
        </div>


     </div>

    </body>
    <script>
        var app = new Vue({
            el: "#app",
            data: {
            sup: [],
            set:"1",
            ref: [],
            type: [],
            im: [],
            car1: [],
            nbr: [],
            id: [],
            del:[],
            fs: [],
            nb:"1",
            searchkey:"",    
            searchkey2:"",  
            mgs : [   <?php               $i=0; $req = $bdd->prepare('SELECT * FROM imprimante where statut =? order by id ');
                                                $req->execute(array(1));
                                           while(  $p=$req->fetch()){ $i=$i+1;  ?>
                                            {id:"<?=$p['id']?>",
                                            ref:"<?=$p['ref']?>",
                                            img:"files/<?=$p['img']?>",
                                            i:"<?=$i?>",
                                             <?php if( $p['type_imprimante'] == 2 ){?>
                                                   type:"couleur",
                                              <?php }else{ ?>
                                                type:"blanc noir",
                                             <?php } ?>
                                            car1:"<?php $req33 = $bdd->prepare('SELECT * FROM cartouche where id =? ');
                                                        $req33->execute(array($p['car1']));
                                                         while( $u=$req33->fetch()){
                                                            echo $u['ref1']; 
                                                         }
                                                         ?>",
                                            future_sup:"location.href='machine.php?sup=<?=$p['id']?>'",
                                            quantité:"<?=$p['quantite']?>" },

                                          <?php } ?>  ]
            },
            computed: {
                filteredList(){
                    return this.mgs.filter((mg) => {
                        return mg.ref.toLowerCase().includes(this.searchkey.toLowerCase());
                    })              
                  }
            }, 
            methods:{
                supprimer: function(mg1,mg2){
                    this.sup.push(mg1);
                    this.ref.push(mg2.ref);
                    this.type.push(mg2.type);
                    this.nbr.push(mg2.quantité);
                    this.id.push(mg2.id);
                    this.im.push(mg2.img);
                    this.fs.push(mg2.future_sup);
                    this.car1.push(mg2.car1);
                    
                },
                fermer() {
                this.sup.splice(0);
                },
                dt: function(mg1,mg2){
                    this.del.push(mg1);
                    this.delete_link.push(mg2);
                    
                },
                minus: function() {
                this.nb= parseInt(this.nb)-parseInt(1);
                },
                plus: function() {
                this.nb= parseInt(this.nb)+parseInt(1);
                },
            }
            
        })
</script>
</html>