<?php
	// include "common/function/function.php";
	$myFile = "syshrms.dat";
	$descriptionmy="adadgerggGdgfvKPEK23-404T0JEGMMVOSDPWEP,F-34,R4,,F-KS-CK0W0ER34JTN430243TRREGRGFDGDFGDFGD";
	$descriptionmy.="FGCXWDASPDQWE0-ERWE23MDSMCZsoandoasndiweriewfnianONIASNIANSOndneonononaooOodnowqndOoconoo";
	$descriptionmy.="oODOJWOQJR002394389JWQNDOWNON24N5N4NNONoONDOdSADA";
		
	if(!file_exists($myFile)){
		$fh = fopen($myFile, 'w');
		fwrite($fh, "localhost^=^root^=^^=^".$descriptionmy);
		fclose($fh);
	}
		
	$fh = fopen($myFile, 'r');
	$data = @explode("^=^", fread($fh, filesize($myFile)));
	fclose($fh);
	
	// For connection
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	if(!$koneksi){
		echo "
		<script language='javascript'>
			alert('Connection to the server error..!!');
			window.top.location='mysqlsetting.php';
		</script>"; 
		exit;
	}else{		
		$pilih_db=sql_select_db($DB, $koneksi);
		if(!$pilih_db){
			echo "
			<script language='javascript'>
				alert('Failed open database or database not found..!!');
				window.top.location='index.php';
			</script>"; 
			exit;
		}
	}
	
	
?>