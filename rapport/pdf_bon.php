<?php  $bdd = new PDO("mysql:host=127.0.0.1;dbname=gpi;charset=utf8","root",""); ?>
<html><link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css"></html>
<?php 

if(isset($_GET['id_bon'])){
    $qtt_tt=0;
    $id=htmlspecialchars($_GET['id_bon']);
    $req_20 = $bdd->prepare('SELECT * FROM bons_element where id_bons =? order by id  ');
    $req_20->execute(array($id));

}
use Dompdf\Dompdf;
use Dompdf\Options;

define("DOMPDF_UNICODE_ENABLED", true);

ob_start();


require_once 'contenu_pdf_bon.php';

$html = ob_get_clean();

ob_end_clean();

require_once '../dompdf/autoload.inc.php';

$options = new Options();

$options->set('defaultFont','courier');




$dompdf = new Dompdf();

    $dompdf->loadHtml($html);
    $dompdf->set_option('isRemoteEnabled', TRUE);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$fichier = 'contenu_pdf_bon';

$dompdf->stream($fichier, Array('Attachment'=>0));
?>
