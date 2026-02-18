<?php
	
	$myFile = "syshrms.dat";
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
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db($DB, $koneksi);
  require_once ("report/fpdf16/fpdf.php");
  
  $trainingid=$_POST["trainingid"];
  
  $query="select * from tbtraactuala where training_id='$trainingid'";
  $mysql=mysql_query($query);
  $r=mysql_fetch_array($mysql);
  if (!$r){
	echo "<b>No Record's Found...</b>";  
  }else{
	$pdf = new FPDF('P','mm', 'A4');
	$pdf->AddPage(); 
	$pdf->SetFont('Times','B','12');
	$pdf->Cell(0, 5, "Training Actual & Attendance", 0, 1,'C');
	$pdf->Ln();
	$pdf->SetFont('Times','','12');
	$pdf->Cell(30, 5, "Training ID", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(50, 5, $r['training_id'], 0, 0,'L');
	$pdf->Cell(37, 5, "", 0, 0,'L');
	$pdf->Cell(30, 5, "Moderator", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(50, 5, $r['moderator'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Location", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['location'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Dept ID", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['deptid'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Training Title", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['training_title'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Date", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['datefr']."    to   ".$r['datetl'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Time", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['timefr']."    to   ".$r['timetl'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Cell(30, 5, "Institut Name", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['institut'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Street", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['street'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "City", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['city'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Country", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['country'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Mentor", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, $r['mentor'], 0, 0,'L');
	$pdf->Ln();
	$pdf->Ln();
	$pdf->Cell(30, 5, "Objective", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['objective'],0,75), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(33, 5, "", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['objective'],75,150), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(33, 5, "", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['objective'],150,225), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Description", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['description'],0,75), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(33, 5, "", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['description'],75,150), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(33, 5, "", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['description'],150,225), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(30, 5, "Remark", 0, 0,'L');
	$pdf->Cell(3, 5, ":", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['remark'],0,75), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(33, 5, "", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['remark'],75,150), 0, 0,'L');
	$pdf->Ln();
	$pdf->Cell(33, 5, "", 0, 0,'L');
	$pdf->Cell(100, 5, substr($r['remark'],150,225), 0, 0,'L');
	$pdf->Ln();	
	$query="select * from tbtraactemplista where training_id='$trainingid' order by companyid, deptid, titleid, empid asc";
	$mysql2=mysql_query($query);
	$n=0;
	$count=0;
	$no=0;
	while($row=mysql_fetch_array($mysql2)){
	  if ($n==0){
	    $pdf->AddPage(); 
	    $pdf->SetFont('Times','B','10');
	    $pdf->Cell(0,5, "Employee List", 0, 0, 'L');
	    $pdf->Ln();	
	    $pdf->Ln();	
	    $pdf->SetFont('Times','B','8');
	    $pdf->Cell(10,5, "No.", 1, 0, 'C');
	    $pdf->Cell(20,5, "Emp. ID", 1, 0, 'C');
	    $pdf->Cell(55,5, "Name", 1, 0, 'C');
	    $pdf->Cell(40,5, "Company ID", 1, 0, 'C');
	    $pdf->Cell(35,5, "Dept ID", 1, 0, 'C');
	    $pdf->Cell(30,5, "Title ID", 1, 0, 'C');
	    $pdf->Ln();	
		$n++;
	  }
	  $no++;
	  $pdf->SetFont('Times','','8');
	  $pdf->Cell(10,5, $no, 1, 0, 'L');
	  $pdf->Cell(20,5, $row['empid'], 1, 0, 'L');
	  $pdf->Cell(55,5, $row['name'], 1, 0, 'L');
	  $pdf->Cell(40,5, $row['companyid'], 1, 0, 'L');
	  $pdf->Cell(35,5, $row['deptid'], 1, 0, 'L');
	  $pdf->Cell(30,5, $row['titleid'], 1, 0, 'L');
	  $pdf->Ln();	
	  
	  $count++;
	  if ($count>=25){$count=0;$n=0;}
	}
	$pdf->Output();
	$pdf->Close();
  }
?>