<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Dompdf namespace 
use Dompdf\Dompdf;
use Dompdf\Options;
class Pdf2{ 
    public function __construct(){
        require_once dirname(__FILE__).'/dompdf/autoload.inc.php';
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Courier');
        //$dompdf = new Dompdf($options);
        $pdf = new Dompdf($options); 
        $CI = & get_instance();
        $CI->dompdf = $pdf; 
    }
} 
?>