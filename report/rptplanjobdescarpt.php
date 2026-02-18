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
	
	$query="select * from `hr_plan`.`tbplanjobdesca`".getMyCookies("queryplan")." order by `empid` desc";
	$mysql=mysql_query($query);
	$num=mysql_num_rows($mysql);
	if(empty($num)){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$pdf = new FPDF('P','mm','A4');
		
		$w=190;
		
		while($r=mysql_fetch_array($mysql)){	
			$comps=@explode(",", $r['companyid']);
			$divs=@explode(",", $r['divisionid']);
			$depts=@explode(",", $r['deptid']);
			$titles=@explode(",", $r['titleid']);
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			if(!empty($temp)){$pdf->Image($temp,95,5,20,20); $pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Planning - Job Description", 0, 0,'C');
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
			$pdf->Cell(80, 6, $r['empid'], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(23, 6, "Name", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(45.8, 6, $r['name'], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Company", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $comps[1], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Division", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $divs[1], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Department", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $depts[1], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Title", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $titles[1], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Report To", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['reportto'], 0, 0, 'L', false);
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
			$pdf->Cell(189.5, 6, "Job Description", 0, 0, 'C', true);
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
			
			$char=$r['job_desc'];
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
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Primary Function", 0, 0, 'C', true);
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
			
			$char=$r['prmry_func'];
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
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			if(!empty($temp)){$pdf->Image($temp,95,5,20,20); $pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Recruitment - Recruitment Request", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();			
			$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
			$pdf->Ln();	
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Duties & Responsibilities", 0, 0, 'C', true);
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
			
			$m=0;
			$duties=array();
			
			$query="select * from `hr_plan`.`tbplandutiesa` where `empid` = '".$r['empid']."' order by `duties` asc";
			$exec=mysql_query($query);
			while($row=mysql_fetch_array($exec)){
				$m++;
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(184.8, 6,(!empty($row['duties']))?"-  ".$row['duties']:"", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
			}
			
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
			$pdf->Cell(189.5, 6, "Qualification Need & Skill", 0, 0, 'C', true);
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
			
			$m=0;
			$qualify=array();
			
			$query="select * from `hr_plan`.`tbplanqualifya` where `empid` = '".$r['empid']."' order by `qualify` asc";
			$exec=mysql_query($query);
			while($row=mysql_fetch_array($exec)){
				$m++;
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(184.8, 6,(!empty($row['qualify']))?"-  ".$row['qualify']:"", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
			}
			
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
			$pdf->Cell(189.5, 6, "Require License / Certification", 0, 0, 'C', true);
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
			
			$m=0;
			$requires=array();
			
			$query="select * from `hr_plan`.`tbplanrequirea` where `empid` = '".$r['empid']."' order by `requires` asc";
			$exec=mysql_query($query);
			while($row=mysql_fetch_array($exec)){
				$m++;
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(184.8, 6,(!empty($row['requires']))?"-  ".$row['requires']:"", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
			}
			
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
			$pdf->Cell(189.5, 6, "Physical Requirement / Work Environment", 0, 0, 'C', true);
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
			
			$m=0;
			$physical=array();
			
			$query="select * from `hr_plan`.`tbplanphysicala` where `empid` = '".$r['empid']."' order by `physical` asc";
			$exec=mysql_query($query);
			while($row=mysql_fetch_array($exec)){
				$m++;
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(184.8, 6,(!empty($row['physical']))?"-  ".$row['physical']:"", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
			}
			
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
			$pdf->Cell(189.5, 6, "Other Function & Responsibilities", 0, 0, 'C', true);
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
			
			$m=0;
			$other=array();
			
			$query="select * from `hr_plan`.`tbplanothera` where `empid` = '".$r['empid']."' order by `other` asc";
			$exec=mysql_query($query);
			while($row=mysql_fetch_array($exec)){
				$m++;
				
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				$pdf->Cell(184.8, 6,(!empty($row['other']))?"-  ".$row['other']:"", 0, 0, 'L', false);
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