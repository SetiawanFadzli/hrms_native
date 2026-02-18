<?php	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	require_once ("report/fpdf16/fpdf.php");
	
if($_GET['action']=='selectuser') {
	$empid=$_GET['empid'];
	$mysql=sql_query("select `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname` from `tbempinfa` where `tbempinfa`.`empid`='$empid'");
	$r=sql_fetch_array($mysql);
	if (($r)&&($name=="*")){
		$name=$r[0];
		if($r[1]!=""){$name.=" ".$r[1];}
		if($r[2]!=""){$name.=" ".$r[2];}
	}else{$name="*";}

	$titleid=(empty($_GET['titleid']))?"*":$_GET['titleid'];
	$deptid=(empty($_GET['deptid']))?"*":$_GET['deptid'];
	$assessment=(empty($_GET['assessment']))?"*":$_GET['assessment'];
	$numberquest=(empty($_GET['numberquest']))?"*":$_GET['numberquest'];
	
	$pdf = new FPDF('P','mm','A4');
	$pdf->AddPage();
	$pdf->SetFont('Arial','B',12);
	$pdf->Cell(10,10,'Questioner For '.$assessment);
	$pdf->Ln();

	$sqlquery="SELECT * FROM `tbaprquesta` WHERE `deptid`='$deptid' AND `titleid`='$titleid' AND `empid`='$empid' AND `assessment`='$assessment' ";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
			
		$pdf->SetFont('Arial','',10);
		$pdf->Cell(10,6,$data[numberquest].'. '.$data[askdesc]);
		$pdf->Ln();
		if (!empty($data[choicea])) {
			$pdf->Cell(10,6,'      a.'.$data[choicea]);
			$pdf->Ln();
		}
		if (!empty($data[choiceb])) {
			$pdf->Cell(10,6,'      b.'.$data[choiceb]);
			$pdf->Ln();
		}
		if (!empty($data[choicec])) {
			$pdf->Cell(10,6,'      c.'.$data[choicec]);
			$pdf->Ln();
		}
		if (!empty($data[choiced])) {
			$pdf->Cell(10,6,'      d.'.$data[choiced]);
			$pdf->Ln();
		}
		if (!empty($data[choicee])) {
			$pdf->Cell(10,6,'      e.'.$data[choicee]);
			$pdf->Ln();
		}
		if (!empty($data[choicef])) {
			$pdf->Cell(10,6,'      f.'.$data[choicef]);
			$pdf->Ln();
		}

	}// end while($data=sql_fet

	$pdf->Output();
	$pdf->Close();

}	
?>