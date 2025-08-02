<center> <h5>RAPPORT<h5></center>


<div class="row entete_liste bg-dark" style="margin:0px;width:100%;overflow-y:scroll;">

</div>
<center>
<table class="entete">
            <tr>
                        <td>Date</td>
                        <td>Receveur</td>
                        <td>Marque</td>
                        <td>Référence</td>
                        <td>Code</td>
                        <td>Type</td>
                        <td>Couleur</td>
                        <td>Quantité</td>
        </tr>
</table>

<table class="bd">   
             <?php 
            
             $i=0; while($u = $req_20->fetch()) { $i=$u['nombre'] + $i;
                $req_cartouche = $bdd->prepare('SELECT * FROM cartouche where id =? ');
                $req_cartouche->execute(array($u['id_produit']));
                while( $info_cartouche= $req_cartouche->fetch()){
              ?> 
                    <tr style="width:100vw">
                          <td><?= $u['date_sortie']?></td>
                          <td><?= $u['receveur']?></td>
                          <td><?= $info_cartouche['marque']?></td>
                          <td><?= $info_cartouche['ref1']?></td>
                          <td><?= $info_cartouche['ref2']?></td>
                             <?php if ($info_cartouche['type_cartouche']  == 1) { ?>
                                <td>couleur</td>
                            <?php }else{ ?>
                                <td>Blanc & Noir</td>
                            <?php } ?>
                          <td><?= $info_cartouche['couleur']?></td>
                          <td><?= $u['nombre']?></td>
                    </tr>
              <?php } } ?>
         </table>
        
         <table class="bas">   
                    <tr style="width:100vw">
                          <td>TOTAL</td>
                          <td><?=$i?></td>
                    </tr>
         </table>
</center>


<style>
        .entete{
            border-collapse: collapse;
            width:100%;
           
        }
        .entete tr td{
            border:solid 1px ;
            font-size: 16px;
            font-weight:600;
            min-width:70px;
            height:35px;
            width:11%;
           text-align:center
        }
        .bd{
            border-collapse: collapse;
            width:100%;
        }
        .bd tr td {
            border:solid 1px;
            background:;
            font-size: 12px;
            width:11%;
            height:20px;
            padding-left:3px;
            text-align:center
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
            width:87.5%;
           
        }
        .bas tr td:nth-child(2) {
            width:calc(100% - 87.5%);
            font-weight:600
        }
    </style>
              


