<script>
var app = new Vue({
    el: "#app",
    data: {
    sup: [],
    sup_id:[],
    <?php if($aff == 1){ ?>
    aff:"1",     
     <?php  }else{  ?>
    aff:"0",
     <?php } ?>
    searchkey:"", 
    es:"0",    
    searchkey2:"",  
    mgs : [   <?php                $i=0; $req20 = $bdd->prepare('SELECT * FROM bons where statut=? order by id DESC ');
                                        $req20->execute(array(0));
                                   while(  $p=$req20->fetch()){
                                          $i=$i+1;
                                            
                                      ?>
                                            {
                                            i:"<?=$i?>",
                                            id:"<?=$p['id']?>",
                                            serie:"<?=$p['serie']?>",
                                            quantite:"<?=$p['quantite_articles']?>",
                                            date_creation:"<?=$p['date_creation']?>",
                                            date_creation2:"<?=$dtn=strftime('%d-%m-%Y',strtotime($p['date_creation']))?>",
                                            link1:"location.href='voir_bon.php?id=<?=$p['id']?>'",
                                            link2:"location.href='rapport/pdf_bon.php?id_bon=<?=$p['id']?>'",
                                            },

                                  <?php  } ?>  ],
    

    element : [   <?php                 $req21 = $bdd->query('SELECT * FROM bons_element order by id ');
                                        while(  $pp=$req21->fetch()){

                                            $req22 = $bdd->prepare('SELECT * FROM cartouche where id = ? order by id ');
                                            $req22->execute(array($pp['id_produit']));
                                            while(  $info_element=$req22->fetch()){
                                        
                                      ?>
                                            {
                                            id:"<?=$pp['id']?>",
                                            id_bon:"<?=$pp['id_bons']?>",
                                            qtt:"<?=$pp['qtt']?>",

                                            nature:"cartouche",
                                            marque:"<?=$info_element['marque']?>",
                                            ref1:"<?=$info_element['ref1']?>",
                                            ref2:"<?=$info_element['ref2']?>",
                                            detail:"<?=$info_element['couleur']?>",
                                            },

                                  <?php  } }?>  ],
    
    cartouche : [   <?php                $var=0;
    
                                           if($tp == 0){

                                                $req22 = $bdd->prepare('SELECT * FROM cartouche WHERE   stock <= ? and statut=? order by id ');
                                                $req22->execute(array($qt,1));

                                           }else{

                                                $req22 = $bdd->prepare('SELECT * FROM cartouche WHERE type_cartouche =? and stock <= ? and statut =? order by id ');
                                                $req22->execute(array($tp,$qt,1));
                                           }
                                                
                                        while(  $cart=$req22->fetch()){ $var=$var+1
                                        
                                      ?>
                                            {
                                            i:"<?=$var?>",
                                            id:"<?=$cart['id']?>",
                                            ref1:"<?=$cart['ref1']?>",
                                            ref2:"<?=$cart['ref2']?>",
                                            qtt:"<?=$cart['stock']?>",
                                            marque:"<?=$cart['marque']?>",
                                            type:"<?=$cart['type_cartouche']?>",
                                            couleur:"<?=$cart['couleur']?>",
                                           

                                            },

                                  <?php   }?>  ]
    },
    computed: {
        filteredList(){
            return this.mgs.filter((mg) => {
                return mg.date_creation.toLowerCase().includes(this.searchkey.toLowerCase());
            })              
          }
    }, 
    methods:{
        supprimer: function(mg1){
            this.sup.push(mg1);
        },
        sup_bon: function(mg1){
            this.sup_id.push(mg1);
        },
        fermer() {
        this.sup.splice(0);
        },
        eject(id){
            this.$delete(this.cartouche, id);
        },
        regul: function(){
            this.cartouche.ad.push(20);
        }
    }
    
})
</script>