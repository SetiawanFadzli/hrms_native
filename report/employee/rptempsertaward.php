<?php
	require_once ("report/fpdf16/fpdf.php");
	include "function_file/function_cookies.php";
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$WHERE = getMyCookies("queryemp");
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	if(!empty($WHERE)){
		$WHERE.=" and `tbempaward`.`approved` = 'c'";
	}else{
		$WHERE.=" `tbempaward`.`approved` = 'c'";
	}	
	$now1 = date("d-M-Y");
	$tanggal = substr($now1, 0,2);
	$bulan = substr($now1, 3,3);
	$tahun = substr($now1, 7,8);
	if(strtolower($bulan)=="january"){
		$bulan="januari";
	}elseif(strtolower($bulan)=="february"){
		$bulan="februari";
	}elseif(strtolower($bulan)=="march"){
		$bulan="maret";
	}elseif(strtolower($bulan)=="april"){
		$bulan="april";
	}elseif(strtolower($bulan)=="may"){
		$bulan="mei";
	}elseif(strtolower($bulan)=="june"){
		$bulan="juni";
	}elseif(strtolower($bulan)=="july"){
		$bulan="juli";
	}elseif(strtolower($bulan)=="august"){
		$bulan="agustus";
	}elseif(strtolower($bulan)=="september"){
		$bulan="september";
	}elseif(strtolower($bulan)=="october"){
		$bulan="oktober";
	}elseif(strtolower($bulan)=="november"){
		$bulan="nopember";
	}elseif(strtolower($bulan)=="december"){
		$bulan="desember";
	}
	$now=$tanggal." ".ucfirst($bulan)." ".$tahun;


	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$compn = explode(",",$companyids);
	$username=getMyCookies('keico_username');
	
	$query="select * from `tbtcompanya` where `companyname`='$compn[1]'";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
	$jum=sql_num_rows($exe);
	if($jum > 0){	
		$temp = $row["imagedir"]; 	
	}
	
	$query="SELECT `tbempinfa`.`empid`, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, `tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`titleid`, `tbempaward`.`tgl`, `tbempaward`.`namaaward`, `tbempaward`.`namapemberi`, `tbempaward`.`descr`, `tbempaward`.`approved` FROM `tbempinfa` inner join `tbempaward` on `tbempinfa`.`empid`=`tbempaward`.`empid` where ".$WHERE;
	$sql=sql_query($query);
	$ttl=sql_num_rows($sql);
	if($ttl<=0){ 
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$pdf = new FPDF('L','mm', 'A4');		
		while($r = sql_fetch_array($sql)){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";			
			
			$descr = $r['namaaward'];
			$pemberi = $r['namapemberi'];
			
			
			$pdf->AddPage();
			if(!empty($temp)){$pdf->Image($temp,129,3,35,35);}
			$pdf->SetFont('Times','B','12');
			$pdf->SetFillColor(0,0,0);
			//if(!empty($temp)){$pdf->Image($temp,95,5,20,20); $pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','B','40');
			$pdf->Cell(277, 10, "SERTIFIKAT", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Arial','','13');
			$pdf->Cell(277, 5, "Diberikan kepada : ", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','I','35');
			$pdf->Cell(277, 5, $name, 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','13');
			$pdf->Cell(277, 5, "Sebagai ".strtolower($descr), 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','13');
			$pdf->MultiCell(277, 10, "Semoga sertifikat ini dapat memberikan dorongan bagi Anda untuk meningkatkan prestasi di masa yang akan datang.", '', 'C', 0); 
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','13');
			$pdf->Cell(277, 5, "...................., ".$now, 0, 0,'R');
			$pdf->Ln(7);			
			$pdf->SetFont('Times','','13');
			$pdf->Cell(277, 5, "Pemberi Penghargaan", 0, 0,'R');
			
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','13');
			$pdf->Cell(277, 5, $pemberi, 0, 0,'R');

				
			//$pdf->Cell(277, 5, "Semoga Sertifikat ini dapat memberikan dorongan bagi Anda untuk meningkatkan prestasi di masa yang akan datang.", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetAutoPageBreak(true,2);

		}
		
		$pdf->Output();
		$pdf->Close();
	}
	
?>