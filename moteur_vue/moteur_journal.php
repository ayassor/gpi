
<script>
var app = new Vue({
    el: "#app",
    data: {



    id_acount: [],
    name_acount: [],
    user_acount: [],
    access_acount: [],
    sup: [],
    section: [],
    searchkey:"",   
    mgs : [   <?php                $i=0; $req20 = $bdd->query('SELECT * FROM journal order by id ');
                                   while(  $p=$req20->fetch()){ $i=$i+1;  ?>
                                    {id:"<?=$p['id']?>",
                                    date:"<?=$p['date_action']?>",
                                    titre:"<?=$p['titre']?>",
                                    détail:"<?=$p['détail']?>",
                                    compte:"<?=$p['compte']?>"
                                    },
                                  
                                  <?php } ?>  ],
 
        comptes : [   <?php           $j=0; $req22 = $bdd->prepare('SELECT * FROM user where statut = ? order by id ');
                                            $req22->execute(array(1));
                                    while(  $c=$req22->fetch()){ $j=$j+1;  ?>
                                    {id:"<?=$c['id']?>",
                                    i:"<?=$j?>",
                                    compte:"<?=$c['compte']?>",
                                    setdroit:"<?=$c['droit']?>",
                                    droit:"<?php if($c['droit'] == 1){
                                        echo"Super administrateur";
                                    }elseif($c['droit'] == 2){
                                        echo"Administrateur";
                                    }else{
                                        echo"Standard";
                                    }
                                        ?>",
                                    utilisateur:"<?=$c['utilisateur']?>"
                                    },
                                  
                                  <?php } ?>  ]
    },
    computed: {
        filteredList(){
            return this.mgs.filter((mg) => {
                return mg.date.toLowerCase().includes(this.searchkey.toLowerCase());
            })              
          }
    }, 
    methods:{
        modifier: function(mg1, mg2, mg3, mg4 ){
            this.id_acount.push(mg1);
            this.name_acount.push(mg2);
            this.user_acount.push(mg3);
            this.access_acount.push(mg4);
        },
            aff: function(data){
            this.section.push(data);
        }
    }
    
})
</script>