<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); ?>
<html><link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css"></html>
<?php 

use Dompdf\Dompdf;
use Dompdf\Options;

ob_start();


require_once 'contenu_etat_consommable.php';

$html = ob_get_clean();

ob_end_clean();

require_once '../dompdf/autoload.inc.php';

$options = new Options();

$options->set('defaultFont','courier');

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$fichier = 'contenu_etat_consommable';

$dompdf->stream($fichier, Array('Attachment'=>0));
?>
