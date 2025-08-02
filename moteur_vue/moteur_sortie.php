<script>
var app = new Vue({
    el: "#app",
    data: {
    sup: [],
    searchkey:"",  
    nb:"1",
    nbr:"0",    
    searchkey2:"",  
    mgs : [   <?php                $i=0; $req20 = $bdd->query('SELECT * FROM sortie order by id DESC');
                                   while(  $p=$req20->fetch()){ $i=$i+1; 

                                        $req_cartouche = $bdd->prepare('SELECT * FROM cartouche where id =? ');
                                        $req_cartouche->execute(array($p['id_produit']));
                                        while( $info_cartouche= $req_cartouche->fetch()){ 
                                            
                                      ?>
                                    {id:"<?=$p['id']?>",
                                    ref1:"<?=$info_cartouche['ref1']?>",
                                    ref2:"<?=$info_cartouche['ref2']?>",
                                    img:"files/<?=$info_cartouche['img']?>",
                                    marque:"<?=$info_cartouche['marque']?>",
                                    type:"<?=$info_cartouche['type_cartouche']?>",
                                    couleur:"<?=$info_cartouche['couleur']?>",
                                    nombre:"<?=$p['nombre']?>",
                                    date:"<?=strftime('%d-%m-%Y',strtotime($p['date_sortie']))?>",
                                    search:"<?=strftime('%d-%m-%Y',strtotime($p['date_sortie'])).$info_cartouche['ref1'].$info_cartouche['ref2']?>"
,                                    receveur:"<?=$p['receveur']?>",
                                    direction:"<?=$p['direction']?>",
                                    },

                                  <?php } } ?>  ]
    },
    computed: {
        filteredList(){
            return this.mgs.filter((mg) => {
                return mg.search.toLowerCase().includes(this.searchkey.toLowerCase());
            })              
          }
    }, 
    methods:{
        supprimer: function(mg1){
            this.sup.push(mg1);
        },
        fermer() {
        this.sup.splice(0);
        }
    }
    
})
</script>