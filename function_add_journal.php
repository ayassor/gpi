
<?php 

function add_journal($date_action, $titre, $détail, $compte ){
    $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); 
    $journal=$bdd->prepare('INSERT INTO journal ( date_action , titre , détail , compte) VALUES (?,?,?,?)');
    $journal->execute(array($date_action , $titre , $détail ,$compte));
}

?>