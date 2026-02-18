<?php
/**
 * HTML2PDF Librairy - example
 *
 * HTML => PDF convertor
 * distributed under the LGPL License
 *
 * @author      Laurent MINGUET <webmaster@html2pdf.fr>
 *
 * isset($_GET['vuehtml']) is not mandatory
 * it allow to display the result in the HTML format
 */

    // get the HTML
    ob_start();
    include(dirname(__FILE__).'/rptpaysptA1temp.php');
    $content = ob_get_clean();

	$w=8.5 * 25.4;
	$h=13 * 25.4;

    // convert in PDF
    require_once(dirname(__FILE__).'/../html2pdf.class.php');
    try
    {        
        $html2pdf = new HTML2PDF('P', array($w, $h), 'fr');
		$html2pdf->AddFont('Arial','','/_tcpdf_5.0.002/fonts/arial.php');
        $html2pdf->writeHTML($content);
        $html2pdf->Output('SPT1721A1.pdf');
    }
    catch(HTML2PDF_exception $e) {
        echo $e;
        exit;
    }
