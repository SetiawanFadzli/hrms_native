<?php
	require_once ("report/fpdf16/fpdf.php");
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);

$query="select * from `tbtcompanya` where `branchfr`='1,top level'";
$exe=sql_query($query);
$row=sql_fetch_array($exe);
if(!$row){
	$query="select * from `tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
	$exe=sql_query($query);
	$row=sql_fetch_array($exe);
}
$companyid=$row['companyid'];
$company=$row['companyname'];

$temp="";
if(!empty($row['imagedir'])) $temp = $row['imagedir']; 
	
$idinterview=$_GET['idinterview'];
$mysql=sql_query("select * from `tbrctinterviewa` where `id_interview`='$idinterview'");
$r=sql_fetch_array($mysql);

$empid=$r['empid'];
$datefr=$r['date_interview'];
$timefr=$r['timefr'];
$timetl=$r['timetl'];
$location1=substr($r['location'], 0, 75);
$location2=rtrim(substr($r['location'], 76, 75));
$location3=rtrim(substr($r['location'], 151, 75));
$list=$r['recruitid'];
$lists=@explode(",", $list);

$mysql=sql_query("select * from `tbempinfa` where `empid`='$empid'");
$r=sql_fetch_array($mysql);

$name=$r['firstname'];
$name.=(!empty($r['midname']))?" ".$r['midname']:"";
$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Times','B','12');
if(!empty($temp)){$pdf->Image($temp,95,5,20,20); $pdf->Cell(0, 18, "", 0, 1,'C');}
$pdf->Cell(0, 5, $company, 0, 0,'C');
$pdf->Ln();
$pdf->SetFont('Times','B','11');
$pdf->Cell(0, 5, "Recruitment - Schedule Interview", 0, 0,'C');
$pdf->Ln();
$pdf->Ln();
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0,5,'INTERVIEWER');
$pdf->SetFont('Arial','',10);
$pdf->Ln();
$pdf->Cell(5,5,'',0,0,'L');
$pdf->Cell(22,5,'Employee ID',0,0,'L');
$pdf->Cell(3,5,':',0,0,'C');
$pdf->Cell(30,5,$empid,0,0,'L');
$pdf->Ln();
$pdf->Cell(5,5,'',0,0,'L');
$pdf->Cell(22,5,'Name',0,0,'L');
$pdf->Cell(3,5,':',0,0,'C');
$pdf->Cell(30,5,$name,0,0,'L');
$pdf->Ln();
$pdf->Ln();
$pdf->Cell(27,5,'Date',0,0,'L');
$pdf->Cell(3,5,':',0,0,'C');
$pdf->Cell(50,5,$datefr,0,0,'L');
$pdf->Ln();
$pdf->Cell(27,5,'Time',0,0,'L');
$pdf->Cell(3,5,':',0,0,'C');
$pdf->Cell(50,5,$timefr." - ".$timetl,0,0,'L');
$pdf->Ln();
$pdf->Cell(27,5,'Location',0,0,'L');
$pdf->Cell(3,5,':',0,0,'C');
$pdf->Cell(100,5,$location1,0,0,'L');
$pdf->Ln();
$pdf->Cell(30,5,'',0,0,'C');
$pdf->Cell(100,5,$location2,0,0,'L');
$pdf->Ln();
$pdf->Cell(30,5,'',0,0,'C');
$pdf->Cell(100,5,$location3,0,0,'L');
$pdf->Ln();
$pdf->Ln();
$pdf->SetFont('Arial','B',10);
$pdf->Cell(100,9,"LIST APPLICANT",0,0,'L');
$pdf->SetFont('Arial','B',9);
$pdf->Ln();
$pdf->SetFillColor(249, 249, 249);
$w=185;
$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
$pdf->Ln();
$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
$pdf->Cell(30, 7, "Recruitment ID", 0, 0, 'C', true);
$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
$pdf->Cell(50, 7, "Name", 0, 0, 'C', true);
$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
$pdf->Cell(40, 7, "Position", 0, 0, 'C', true);
$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
$pdf->Cell(63.5, 7, "Title", 0, 0, 'C', true);
$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
$pdf->Ln();
$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
$pdf->Ln();
$pdf->SetFillColor(255, 255, 255);
$pdf->SetFont('Arial','',9);
if(!empty($list)){
	for($i=0;$i<count($lists);$i++){
		$mysql=sql_query("select * from `tbrctpersinfa` where `empid`='".$lists[$i]."'");
		$r=sql_fetch_array($mysql);
		
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
		$positions=@explode(",", $r['positionid']);
		$position=$positions[1];
		
		$titles=@explode(",", $r['titleid']);
		$title=$titles[1];
		
		$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
		$pdf->Cell(30, 7, $lists[$i], 0, 0, 'L', true);
		$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
		$pdf->Cell(50, 7, $name, 0, 0, 'L', true);
		$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
		$pdf->Cell(40, 7, $position, 0, 0, 'L', true);
		$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
		$pdf->Cell(63.5, 7, $title, 0, 0, 'L', true);
		$pdf->Cell(0.3, 7, "", 1, 0, 'L', false);
		$pdf->Ln();
		$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
		$pdf->Ln();
	}
}
$pdf->Output();
$pdf->Close();
?>