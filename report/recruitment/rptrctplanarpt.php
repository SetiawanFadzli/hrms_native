<?php
	include "function_file/function_cookies.php";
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
	if(!empty($row['imagedir'])) $temp =$row['imagedir']; 
	
	$query="select * from `tbrctplana`".getMyCookies("queryrct")." order by `requestid` desc";
	$mysql=sql_query($query);
	$num=sql_num_rows($mysql);
	if(empty($num)){
		echo "<strong>No Record's Found !!</strong>";
	}else{
		$pdf = new FPDF('P','mm','A4');
		
		$w=190;
		
		while($r=sql_fetch_array($mysql)){
			$comps=@explode(",", $r['company']);
			$comp=$comps[1];
			$divs=@explode(",", $r['division']);
			$div=$divs[1];
			$depts=@explode(",", $r['department']);
			$dept=$depts[1];
			$titles=@explode("^", $r['title_req']);
			$ttltitle=intval(count($titles) / 3) + 1;
			
			$title=array();
			
			for($i=0;$i<count($titles);$i++){
				$titlenm=@explode(",", $titles[$i]);
				$title[$i]=$titlenm[1];
			}
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			if(!empty($temp)){$pdf->Image($temp,95,5,20,20); $pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Recruitment - Recruitment Request", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(0.3, 6, "", 1, 0, 'L', true);
			$pdf->SetFillColor(245,245,245);
			$pdf->Cell(189.5, 6, "Requested By", 0, 0, 'C', true);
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
			$pdf->Cell(30, 6, "Request ID", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->SetFont('Times','B','10');
			$pdf->Cell(80, 6, $r['requestid'], 0, 0, 'L', false);
			$pdf->SetFont('Times','','10');
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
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
			$pdf->Cell(30, 6, "Project ID", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $r['projectid'], 0, 0, 'L', false);
			$pdf->Cell(23, 6, "Report To", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, $r['reportto'], 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
				
			$char=$r['lokasi'];
			$max=50;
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
				
				if ($k==1){
					$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
					$pdf->Cell(5, 6, "", 0, 0, 'L', false);
					$pdf->Cell(30, 6, "Location", 0, 0, 'L', false);
					$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
					$pdf->Cell(80, 6, trim(substr($char, $dump, $length)), 0, 0, 'L', false);
					$pdf->Cell(23, 6, "", 0, 0, 'L', false);
					$pdf->Cell(3, 6, "", 0, 0, 'C', false);
					$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
					$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
					$pdf->Ln();
				}else{
					$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
					$pdf->Cell(5, 6, "", 0, 0, 'L', false);
					$pdf->Cell(30, 6, "", 0, 0, 'L', false);
					$pdf->Cell(3, 6, "", 0, 0, 'C', false);
					$pdf->Cell(80, 6, trim(substr($char, $dump, $length)), 0, 0, 'L', false);
					$pdf->Cell(23, 6, "", 0, 0, 'L', false);
					$pdf->Cell(3, 6, "", 0, 0, 'C', false);
					$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
					$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
					$pdf->Ln();
				}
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
			$pdf->Cell(189.5, 6, "Position Required", 0, 0, 'C', true);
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
			$pdf->Cell(30, 6, "Company", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $comp, 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Division", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $div, 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Cell(5, 6, "", 0, 0, 'L', false);
			$pdf->Cell(30, 6, "Department", 0, 0, 'L', false);
			$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
			$pdf->Cell(80, 6, $dept, 0, 0, 'L', false);
			$pdf->Cell(23, 6, "", 0, 0, 'L', false);
			$pdf->Cell(3, 6, "", 0, 0, 'C', false);
			$pdf->Cell(45.8, 6, "", 0, 0, 'L', false);
			$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
			$pdf->Ln();
			
			$m=0;
			for ($i=0;$i<$ttltitle;$i++){
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Cell(5, 6, "", 0, 0, 'L', false);
				if($i==0){
					$pdf->Cell(30, 6, "Title", 0, 0, 'L', false);
					$pdf->Cell(3, 6, ":", 0, 0, 'C', false);
				}else{
					$pdf->Cell(30, 6, "", 0, 0, 'L', false);
					$pdf->Cell(3, 6, "", 0, 0, 'C', false);
				}
				$pdf->Cell(50, 6, "-  ".$title[$m], 0, 0, 'L', false);
				$pdf->Cell(50, 6, (!empty($title[$m + 1]))?"-  ".$title[$m + 1]:"", 0, 0, 'L', false);
				$pdf->Cell(51.8, 6, (!empty($title[$m + 2]))?"-  ".$title[$m + 2]:"", 0, 0, 'L', false);
				$pdf->Cell(0.1, 6, "", 1, 0, 'L', true);
				$pdf->Ln();
				
				$m+=3;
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
			$pdf->Cell(189.5, 6, "Qualification", 0, 0, 'C', true);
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
			
			$char=$r['qualify'];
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
			$query="select * from `tbrctplandutiesa` where `requestid` = '".$r['requestid']."' order by `duties` asc";
			$exec=sql_query($query);
			while($row=sql_fetch_array($exec)){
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
			
			$query="select * from `tbrctplanqualifya` where `requestid` = '".$r['requestid']."' order by `qualify` asc";
			$exec=sql_query($query);
			while($row=sql_fetch_array($exec)){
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
			
			$query="select * from `tbrctplanrequirea` where `requestid` = '".$r['requestid']."' order by `requires` asc";
			$exec=sql_query($query);
			while($row=sql_fetch_array($exec)){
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
			
			$query="select * from `tbrctplanphysicala` where `requestid` = '".$r['requestid']."' order by `physical` asc";
			$exec=sql_query($query);
			while($row=sql_fetch_array($exec)){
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
			
			$query="select * from `tbrctplanothera` where `requestid` = '".$r['requestid']."' order by `other` asc";
			$exec=sql_query($query);
			while($row=sql_fetch_array($exec)){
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
				
		$pdf->Output();
		$pdf->Close();
	}
?>