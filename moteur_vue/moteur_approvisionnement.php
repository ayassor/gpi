<script>
var app = new Vue({
    el: "#app",
    data: {
    sup: [],
    list: [],
    searchkey:"",  
    nb:"1",
    nbr:"0",    
    searchkey2:"",  
    mgs : [   <?php                $i=0; $req20 = $bdd->query('SELECT * FROM approvisionnement order by id DESC');
                                   while(  $p=$req20->fetch()){ $i=$i+1; 

                                        $req_cartouche = $bdd->prepare('SELECT * FROM cartouche where id =? and statut = ? ');
                                        $req_cartouche->execute(array($p['id_produit'],1));
                                        while( $info_cartouche= $req_cartouche->fetch()){ 
                                            
                                      ?>
                                                {id:"<?=$p['id']?>",
                                                ref1:"<?=$info_cartouche['ref1']?>",
                                                ref2:"<?=$info_cartouche['ref2']?>",
                                                marque:"<?=$info_cartouche['marque']?>",
                                                type:"<?=$info_cartouche['type_cartouche']?>",
                                                couleur:"<?=$info_cartouche['couleur']?>",
                                                nombre:"<?=$p['quantitee']?>",
                                                date:"<?=$p['date_approvisionnement']?>",
                                                date2:"<?=strftime('%d-%m-%Y',strtotime($p['date_approvisionnement']))?>",
                                                compte:"<?=$p['id_user']?>",
                                                num_appro:"<?=$p['facture']?>"
                                                },

                                  <?php } } ?>  ],
                                  
     mgs2 : [  <?php               $i=0; $req26 = $bdd->prepare('SELECT * FROM cartouche where statut = ? order by id ');
                                          $req26->execute(array(1));
                                   while(  $c=$req26->fetch()){ $i=$i+1;  ?>
                                    {id:"<?=$c['id']?>",
                                    ref1:"<?=$c['marque']?> <?=$c['ref1']?>",
                                    ref2:"<?=$c['ref2']?>",
                                    img:"files/<?=$c['img']?>",
                                    img2:"<?=$c['img']?>",
                                    type:"<?=$c['type_cartouche']?>",
                                    couleur:"<?=$c['couleur']?>",
                                    stock:"<?=$c['stock']?>",
                                    i:"<?=$i?>" },

                                  <?php } ?>   ],
    },
    computed: {
        filteredList(){
            return this.mgs.filter((mg) => {
                return mg.date.toLowerCase().includes(this.searchkey.toLowerCase());
            })              
          },
          filteredList2(){
            return this.mgs2.filter((mg2) => {
                return mg2.ref1.toLowerCase().includes(this.searchkey2.toLowerCase());
            })              
          },
    }, 
    methods:{
        supprimer: function(mg1){
            this.sup.push(mg1);
        },
        fermer() {
        this.sup.splice(0);
        },
        addtolist(article,id) {
                this.list.push({
                    id: article.id,
                    ref1: article.ref1,
                    ref2: article.ref2,
                    couleur: article.couleur,
                    type: article.type,
                });
                this.$delete(this.mgs2, id);
        },
        deletinlist(article,id){
            this.mgs2.push({
                    id: article.id,
                    ref1: article.ref1,
                    ref2: article.ref2,
                    couleur: article.couleur,
                    type: article.type,
                });
                this.$delete(this.list, id);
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