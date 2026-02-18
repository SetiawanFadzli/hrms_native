<?php
	// HTMLtoPDF
	ob_start();
	@ini_set('memory_limit', '-1');
	set_time_limit(0);
	
    include(dirname(__FILE__).'/rptpayspt1721a1tempa_masa.php');
    $content = ob_get_clean();

	$w=8.5 * 25.4;
	$h=13 * 25.4;
    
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
