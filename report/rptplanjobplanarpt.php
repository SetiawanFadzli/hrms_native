<?php
	include "../function_file/function_cookies.php";
	
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_sec", $koneksi);
	require_once ("fpdf16/fpdf.php");
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,top level'";
	$exe=mysql_query($query);
	$row=mysql_fetch_array($exe);
	if(!$row){
		$query="select * from `hr_atts`.`tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$exe=mysql_query($query);
		$row=mysql_fetch_array($exe);
	}
	$companyid=$row['companyid'];
	$company=$row['companyname'];
	
	$temp="";
	if(!empty($row['imagedir'])){
	$image = ImageCreateFromString($row['imagedir']); 
		$temp = 'tra.jpg'; 
		ImageJPEG($image,$temp,75); 
	}
	
	$query="select * from `hr_plan`.`tbplanjobplana`".getMyCookies("queryplan")." order by `empid` desc";
	$mysql=mysql_query($query);
	$num=mysql_num_rows($mysql);
	if(empty($num)){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$pdf = new FPDF('P','mm','A4');
		
		$w=190;
		
		while($r=mysql_fetch_array($mysql)){
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			if(!empty($temp)){$pdf->Image($temp,95,5,20,20); $pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Planning - Job Planning", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Position", 0, 0, 'C', true);
			$pdf->SetFillColor(0,0,0);
			$pdf->Cell(0.2, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(255,255,255);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Employee ID", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(75, 6, $r['empid'], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(23, 6, "Name", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(50.8, 6, $r['name'], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Company", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['companyid'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Division", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['divisionid'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Department", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['deptid'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Title", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['titleid'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Description Planning", 0, 0, 'C', true);
			$pdf->SetFillColor(0,0,0);
			$pdf->Cell(0.2, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(255,255,255);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Job Title", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(75, 6, $r['job_title'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "Job Category", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(50.8, 6, $r['job_category'], 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Duration", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(75, 6, intval($r['duration'])." Hours", 0, 0, 'L', false);
			$pdf->Cell(23, 6, "Date", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(50.8, 6, date("d M Y", strtotime($r['datefr']))."  To  ".date("d M Y", strtotime($r['datetl'])), 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Immediate", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(75, 6, $r['immediate'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "Report To", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(50.8, 6, $r['reportto'], 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Objective", 0, 0, 'C', true);
			$pdf->SetFillColor(0,0,0);
			$pdf->Cell(0.2, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(255,255,255);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','','10');
			
			$char=$r['objective'];
			$max=114;
			$line=intval(strlen($char) / $max) + 1;
			$tempchar=0;
			$dump=0;
			$length=0;
							
			for ($k=1;$k<=$line;$k++){
				$start=($k>1)?1:0;
				
				$dump+=$length;
								
				for($l=0;$l<10;$l++){
					$str=substr($char, $dump, $max);
					if(substr($str, strlen($str) - ($l + 1), 1) == " "){
						$length=$max - $l;
						break;
					}else{
						$length=$max;
					}
				}								
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(184.8, 6, trim(substr($char, $dump, $length)), 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();				
			}
						
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Cell(189.8, 3, "", 0, 0, 'C', false);
			$pdf->Cell(0.1, 3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();
		}
		
		unlink($temp); // Delete temporary image
		
		$pdf->Output();
		$pdf->Close();
	}
?>