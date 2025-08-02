<?php 
    if($car['couleur'] == 'Jaune'){
        echo '#ffc107';
    }elseif ($car['couleur'] == 'Rouge') {
        echo 'rgb(200,50,50)';
    }elseif ($car['couleur'] == 'Bleu') {
        echo 'rgb(50,50,250)';
    }else{
        echo'rgb(50,50,50)';
    }
?>