<?php
	$myFile = "../syshrms.dat";
	$descriptionmy="adadgerggGdgfvKPEK23-404T0JEGMMVOSDPWEP,F-34,R4,,F-KS-CK0W0ER34JTN430243TRREGRGFDGDFGDFGD";
	$descriptionmy.="FGCXWDASPDQWE0-ERWE23MDSMCZsoandoasndiweriewfnianONIASNIANSOndneonononaooOodnowqndOoconoo";
	$descriptionmy.="oODOJWOQJR002394389JWQNDOWNON24N5N4NNONoONDOdSADA";
		
	if(!file_exists($myFile)){
		$fh = fopen($myFile, 'w');
		fwrite($fh, "^=^".$descriptionmy);
		fclose($fh);
	}
		
	$fh = fopen($myFile, 'r');
	$data = @explode("^=^", fread($fh, filesize($myFile)));
	fclose($fh);
		
	$passmy=$data[0];
?>