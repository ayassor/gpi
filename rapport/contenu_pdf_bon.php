 
 <?php  $req77=$bdd->prepare("SELECT * FROM bons where id = ?");
         $req77->execute(array($id));  
         $dt_search=$req77->fetch(); ?>

 <h5>BON DE COMMANDE</h5>

 <h5>DATE :<?=$dtn=strftime('%d-%m-%Y',strtotime($dt_search['date_creation'])) ?></h5>



<div class="row entete_liste bg-dark" style="margin:0px;width:100%;overflow-y:scroll;">

</div>
<center>
<table class="entete">
            <tr>
                        <td>Imprimante</td>
                        <td>CARTOUCHE</td>
                        <td>REFERENCE</td>
                        <td>EN STOCK</td>
                        <td>A ACHETER</td>
        </tr>
</table>

<table class="bd">   
             <?php 
            
            $imp_hold=0;
             $i=0; while($u = $req_20->fetch()) { $i=1 + $i; $qtt_tt=$qtt_tt + $u['qtt'];
                $req_cartouche = $bdd->prepare('SELECT * FROM cartouche where id =? ');
                $req_cartouche->execute(array($u['id_produit']));
                while( $info_cartouche= $req_cartouche->fetch()){
              ?> 
                    <tr style="width:100vw">
                    <?php $req33 = $bdd->prepare('SELECT * FROM imprimante  where car1 =? or car2 =?  or car3 =?  or car4 =? ');
                                    $req33->execute(array($info_cartouche['id'],$info_cartouche['id'],$info_cartouche['id'],$info_cartouche['id']));
                                    while( $t=$req33->fetch()){
                                        if($t['ref'] ==  $imp_hold){ ?>
                                            <td style="border-top:solid 3px white"> </td>
                                      <?php  }else{ ?>
                                            <td> <?=$t['ref']?> </td>
                                      <?php  }        
                                            
                                        $imp_hold= $t['ref'];
                        } ?>
                          <td> <?= $info_cartouche['marque']." ".$info_cartouche['ref1']?></td>
                          <td><?= $info_cartouche['ref2']." ".$info_cartouche['couleur']?></td>
                          <td><?= $info_cartouche['stock']?></td>
                          <td><?= $u['qtt']?></td>
                    </tr>
              <?php } } ?>
         </table>
        
          
</center>


<style>
        .entete{
            border-collapse: collapse;
            width:100%;
           
        }
        .entete tr td{
            border:solid 1px ;
            font-size: 12px;
            font-weight:600;
            min-width:70px;
            height:35px;
            width:11%;
           text-align:center
        }
        .entete tr td:nth-child(1){
            width:30%;
            text-align: left;
        }
        .bd{
            border-collapse: collapse;
            width:100%;
        }
        .bd tr td {
            border:solid 1px;
            background:;
            font-size: 13px;
            width:11%;
            height:20px;
            padding-left:3px;
            text-align:center
        }
        .bd tr td:nth-child(1) {
            width:30%;
            text-align: left;
            font-weight: 600;
        }
        .bas{
            border-collapse: collapse;
            width:100%;
        }
        .bas tr td {
            border:solid 1px;
            background:;
            font-size: 14px;
            height:20px;
            padding-left:3px;
            text-align:center
        }
        .bas tr td:nth-child(1) {
            width:85.7%;
           
        }
        .bas tr td:nth-child(2) {
            width:calc(100% - 85.7%);
            font-weight:600
        }
    </style>
              


