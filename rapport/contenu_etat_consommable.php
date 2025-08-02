<center> <p style="margin:0px;font-size:22px">ETAT CONSOMMABLES</p></center>
<center><p><?=date('d-m-Y'); ?></p> </center>

<div style="margin:0px;width:100%;overflow-y:scroll;">

</div>
<center>
<table class="entete">
            <tr>
                        
                        <td>Imprimante</td>
                        <td>Désignation</td>
                        <td>Référence</td>
                        <td>Quantité</td>
            </tr>
</table>

<table class="bd">   
             <?php  $imp_hold=0;
             $req_20 = $bdd->prepare('SELECT * FROM cartouche where statut =? order by ref2 ');
             $req_20->execute(array(1));
             $i=0; while($u = $req_20->fetch()) { $i=$u['stock'] + $i;
            
              ?> 
                    <tr style="width:100vw">
                         <?php $req33 = $bdd->prepare('SELECT * FROM imprimante  where car1 =? or car2 =?  or car3 =?  or car4 =? ');
                                    $req33->execute(array($u['id'],$u['id'],$u['id'],$u['id']));
                                    while( $t=$req33->fetch()){
                                        if($t['ref'] ==  $imp_hold){ ?>
                                            <td style="border-top:solid 3px white"> </td>
                                      <?php  }else{ ?>
                                            <td> <?=$t['ref']?> </td>
                                      <?php  }        
                                            
                                        $imp_hold= $t['ref'];
                        } ?>
                                                       
                          <td>Cartouche <?= $u['marque']." ".$u['ref1']  ?></td>
                          <td><?= $u['ref2']." ".$u['couleur']?></td>
                          <td><?= $u['stock']?></td>
                    </tr>
              <?php  } ?>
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
            width:20%;
           text-align:center
        }
        .entete tr td:nth-child(1){
            width:40%;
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
            width:20%;
            font-weight:;
            font-family: Arial, Helvetica, sans-serif;
            height:25px;
            padding-left:3px;
            text-align:center
        }
          .bd tr td:nth-child(1) {
            width:40%;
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
            font-size: 13px;
            height:25px;
            padding-left:3px;
            text-align:center
        }
        .bas tr td:nth-child(1) {
            width:80%;
           
        }
        .bas tr td:nth-child(2) {
            width:calc(100% - 80%);
            font-weight:600
        }
    </style>
              


