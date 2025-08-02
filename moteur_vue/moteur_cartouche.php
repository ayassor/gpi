<script>
var app = new Vue({
    el: "#app",
    data: {
    sup: [],
    im: [],
    im2: [],
    marque: [],
    ref1: [],
    ref2: [],
    type: [],
    couleur: [],
    machine:[],
    stock: [],
    fs: [],
    del: [0],
    searchkey:"",  
    set:"1", 
    nb:"1",
    lim:"0",
    searchkey2:"",  
    mgs : [   <?php               $i=0; $req20 = $bdd->prepare('SELECT * FROM cartouche where statut = ? order by ref2  ');
                                        $req20->execute(array(1));
                                   while(  $p=$req20->fetch()){ $i=$i+1;  ?>
                                    {id:"<?=$p['id']?>",
                                    future_sup:"location.href='cartouches.php?sup=<?=$p['id']?>'",
                                    ref1:"<?=$p['ref1']?>",
                                    ref2:"<?=$p['ref2']?>",
                                    img:"files/<?=$p['img']?>",
                                    img2:"<?=$p['img']?>",
                                    marque:"<?=$p['marque']?>",
                                    type:"<?=$p['type_cartouche']?>",
                                    couleur:"<?=$p['couleur']?>",
                                    stock:<?=$p['stock']?>,
                                    machine:"<?php $req33 = $bdd->prepare('SELECT * FROM imprimante  where car1 =? or car2 =?  or car3 =?  or car4 =? ');
                                                        $req33->execute(array($p['id'],$p['id'],$p['id'],$p['id']));
                                                         while( $u=$req33->fetch()){
                                                            echo $u['ref'].", "; 
                                                         } ?>",
                                    bidouille:"<?php $req33 = $bdd->prepare('SELECT * FROM imprimante  where car1 =? or car2 =?  or car3 =?  or car4 =? ');
                                                        $req33->execute(array($p['id'],$p['id'],$p['id'],$p['id']));
                                                         while( $u=$req33->fetch()){
                                                            echo $u['ref']; 
                                                         }echo$p['ref1'].$p['ref2'].$p['couleur'];  ?>",
                                                        
                                    
                                  
                                    i:"<?=$i?>" },

                                  <?php } ?>  ]
    },
    computed: {
        filteredList(){
            return this.mgs.filter((mg) => { 
                return mg.bidouille.toLowerCase().includes(this.searchkey.toLowerCase());
                
               
            })              
          }
    }, 
    methods:{
        supprimer: function(mg1, mg2, mg3, mg4, mg5, mg6, mg7, mg8, mg9, mg10,mg11 ){
            this.sup.push(mg1);
            this.im.push(mg2);
            this.im2.push(mg3);
            this.marque.push(mg4);
            this.ref1.push(mg5);
            this.ref2.push(mg6);
            this.type.push(mg7);
            this.couleur.push(mg8);
            this.stock.push(mg9);
            this.fs.push(mg10);
            this.machine.push(mg11);

        },
        deletfonction: function(mg, mg2){
            this.del.push(mg);
            this.fs.push(mgs);
        },
        fermer() {
        this.sup.splice(0);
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