<?php	
	require_once ("function_file/function_cookies.php");
	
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
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);	
	require_once ("report/fpdf16/fpdf.php");
	$username=getMyCookies("keico_username");
	$now=date("Y-m-d");
		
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
	$imglogo=$row['imagedir'];
	
	$mysql=sql_query(getMyCookies("queryaprrct"));
	$num=sql_num_rows($mysql);
	if($num>0){	
		$pdf = new FPDF('P','mm','A4');
	
		while($r=sql_fetch_array($mysql)){
			$empid=$r['empid'];
			$empid2=$r['appraiserid'];
			$positionid2=$r['positionid'];
			$titleid2=$r['titleid'];
			$periode=$r['yearfr'];
			$levelses1=$r['answer1_level'];
			$levelses2=$r['answer2_level'];
			$conclusionses1=$r['conclusion1'];
			$conclusionses2=$r['conclusion2'];
			$levels1=@explode(",", $levelses1);
			$levels2=@explode(",", $levelses2);
			$conclusions1=@explode("^", $conclusionses1);
			$conclusions2=@explode("^", $conclusionses2);
			$value1=$r['answer1_value'];
			$value2=$r['answer2_value'];
			$value=round(((($value1 + $value2) / 2) / (count($levels1) * 4)) * 100, 2);
			
			$opt1=(strtolower($r['type_status']) != "probationary passed")?false:true;
			$opt2=(strtolower($r['type_status']) != "annual")?false:true;
			$opt3=(strtolower($r['type_status']) != "special")?false:true;
			
			$query="select * from `tbempinfa` where `empid`='$empid'";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
			$name=$row['firstname'];
			$name.=(!empty($row['midname']))?" ".$row['midname']:"";
			$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
			
			$divisions=@explode(",", $row['divisionid']);
			$departments=@explode(",", $row['deptid']);
			$titles=@explode(",", $row['titleid']);
			$positions=@explode(",", $row['positionid']);
			
			$divisionid=$divisions[1];
			$deptid=$departments[1];
			$titleid=$titles[1];
			$positionid=$positions[1];
			
			$query="select * from `tbempinfa` where `empid`='$empid2'";
			$exe=sql_query($query);
			$row=sql_fetch_array($exe);
			$name2=$row['firstname'];
			$name2.=(!empty($row['midname']))?" ".$row['midname']:"";
			$name2.=(!empty($row['lastname']))?" ".$row['lastname']:"";
			
			$temp="";
			if(!empty($imglogo)){
			$image = ImageCreateFromString($imglogo); 
				$temp = 'IMGLOGO_'.$companyid.'.jpg'; 
				ImageJPEG($image,$temp,75); 
			}
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			if(!empty($temp)){$pdf->Image($temp,95,5,20,20);$pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Performance Appraisal", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','9');
			$pdf->Cell(30, 5, "Emp ID", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $empid, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Appraiser ID", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5, $empid2, 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(30, 5, "Name", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $name, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Name", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5, $name2, 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(30, 5, "Division", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $divisionid, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Title", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5, $titleid2, 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(30, 5, "Department", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $deptid, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Position", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5, $positionid2, 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(30, 5, "Title", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(70, 5, $titleid, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "Periode Appraisal", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(50, 5, $periode, 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(30, 5, "Position", 0, 0, 'L', false);
			$pdf->Cell(3, 5, ":", 0, 0, 'L', false);
			$pdf->Cell(80, 5, $positionid, 0, 0, 'L', false);
			$pdf->Cell(30, 5, "", 0, 0, 'L', false);
			$pdf->Cell(3, 5, "", 0, 0, 'L', false);
			$pdf->Cell(80, 5, "", 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(20, 3, "", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 1, 0,'C', $opt1);
			$pdf->Cell(45, 3, "    Probationary Passed", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 1, 0,'C', $opt2);
			$pdf->Cell(30, 3, "    Annual", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 1, 0,'C', $opt3);
			$pdf->Cell(40, 3, "    Special", 0, 0, 'L', false);
			$pdf->SetFont('Times','B','7');
			$pdf->Cell(30, 3, "OVERAL RATING (%)", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Cell(20, 3, "", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 0, 0,'C', false);
			$pdf->Cell(45, 3, "", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 0, 0,'C', false);
			$pdf->Cell(30, 3, "", 0, 0, 'L', false);
			$pdf->Cell(2, 2, "", 0, 0,'C', false);
			$pdf->Cell(40, 3, "", 0, 0, 'L', false);
			$pdf->SetFont('Times','B','16');
			$pdf->SetFillColor(249, 249, 249);
			$pdf->Cell(30, 9, $value, 1, 0, 'C', true);
			$pdf->SetFillColor(255, 255, 255);
			$pdf->Ln();	
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(0, 9, "INSTRUCTIONS :", 0, 0, 'L', false);
			$pdf->Ln();	
			$pdf->SetFont('Times','','9');
			$pdf->Cell(5, 5, "1", 0, 0, 'L', false);
			$pdf->Cell(160, 5, "Complete all sections.", 0, 0, 'L', false);
			$pdf->Ln();	
			$pdf->Cell(5, 5, "2", 0, 0, 'L', false);
			$pdf->Cell(160, 5, "Carefully evaluate each of the factors separately, based on recurring day-to-day performance since the last review and not on recent or isolated", 0, 0, 'L', false);
			$pdf->Ln();	
			$pdf->Cell(5, 5, "", 0, 0, 'L', false);
			$pdf->Cell(160, 5, "exceptional events. Use examples, whenever possible, to support each performance rating.", 0, 0, 'L', false);
			$pdf->Ln();	
			$pdf->Cell(5, 5, "3", 0, 0, 'L', false);
			$pdf->Cell(160, 5, "Assessment to be based onc main/major targetted job performed by the employee over the past months according to his/her job description.", 0, 0, 'L', false);
			$pdf->Ln();	
			$pdf->Cell(5, 5, "4", 0, 0, 'L', false);
			$pdf->Cell(160, 5, "For each factor, evaluate the employee using the definitions provided below.", 0, 0, 'L', false);
			$pdf->Ln();	
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$w=188;
			$pdf->Cell($w, 0.5, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->Cell(188, 5, "EXCELLENT (EXCEEDS STANDARDS) (4)", 0, 0, 'L', false);
			$pdf->SetFont('Times','','9');
			$pdf->Ln();
			$pdf->Cell(188, 5, "Performance frequently exceeds the established requirements for the job. The employee fully understands position, takes the appropriate", 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(188, 5, "initiative, and requires only occasional direct supervision.", 0, 0, 'L', false);	
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->Cell($w, 0.5, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(188, 5, "GOOD (FULLY METS STANDARDS) (3)", 0, 0, 'L', false);
			$pdf->SetFont('Times','','9');
			$pdf->Ln();
			$pdf->Cell(188, 5, "Performance fully meets all the established requirements for the job. The employee is familiar with all aspects of the position and performs these", 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(188, 5, "in a competent and satisfactory manner.", 0, 0, 'L', false);	
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->Cell($w, 0.5, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(188, 5, "ACCEPTABLE (USUALLY METS STANDARDS) (2)", 0, 0, 'L', false);
			$pdf->SetFont('Times','','9');
			$pdf->Ln();
			$pdf->Cell(188, 5, "Performance usually meets all the established requirements for the job. The employee's performance occasionally may require improvement.", 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(188, 5, "in a competent and satisfactory manner.", 0, 0, 'L', false);	
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->Cell($w, 0.5, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->SetFont('Times','B','9');
			$pdf->Cell(188, 5, "UNSATISFACTORY (SUBSTANTIALLY SHORT OF STANDARDS) (1)", 0, 0, 'L', false);
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->SetFont('Times','','9');
			$pdf->Ln();
			$pdf->Cell(188, 5, "Performance is considered below established requirements for the job. The employee needs to improve performance significantly to reach", 0, 0, 'L', false);
			$pdf->Ln();
			$pdf->Cell(188, 5, "satisfactory performance and requires daily close supervision and/or additional training to bring performance whitin acceptable limits.", 0, 0, 'L', false);	
			$pdf->Ln();
			$pdf->Cell(188, 5, "Performance plan required.", 0, 0, 'L', false);	
			$pdf->Ln();
			$pdf->Cell(0, 2, "", 0, 1, 'L', false);
			$pdf->Cell($w, 0.5, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0, 5, "", 0, 1, 'L', false);
			$pdf->Ln();
			$pdf->SetFont('Times','B','8');
			$pdf->Cell(185, 5, "The care and accuracy with which this appaisal is completed will", 0, 0, 'C', false);	
			$pdf->Ln();
			$pdf->Cell(185, 5, "determine its value to you, to the employee, and to the organization.", 0, 0, 'C', false);	
			
			$m=0;
			$query="select * from `tbaprcorea` order by `number_id` asc";
			$exe=sql_query($query);
			$num=sql_num_rows($exe);
			if ($num > 0){				
				$n=0;
				while($row=sql_fetch_array($exe)){
					if($m % 5 == 0){
						$pdf->AddPage();
						$pdf->SetFont('Times','B','12');
						if(!empty($temp)){$pdf->Image($temp,95,5,20,20);$pdf->Cell(0, 18, "", 0, 1,'C');}
						$pdf->Cell(0, 5, $company, 0, 0,'C');
						$pdf->Ln();
						$pdf->SetFont('Times','B','11');
						$pdf->Cell(0, 5, "Performance Appraisal", 0, 0,'C');
						$pdf->Ln();
						$pdf->Ln();
						$pdf->Ln();
						$pdf->SetFont('Times','B','7');
						$pdf->SetFillColor(249, 249, 249);
						$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
						$pdf->Ln();
						$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
						$pdf->Cell(44, 7, "DESCRIPTION", 0, 0, 'C', true);
						$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
						$pdf->Cell(94.3, 7, "PERFORMANCE LEVEL", 0, 0, 'C', true);
						$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
						$pdf->Cell(16, 7, "RATE", 0, 0, 'C', true);
						$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
						$pdf->Cell(16, 7, "APPRAISER", 0, 0, 'C', true);
						$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
						$pdf->Cell(16, 7, "SUPERIOR", 0, 0, 'C', true);
						$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
						$pdf->SetFont('Times','','7');
						$pdf->Ln();
						$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
						$pdf->Ln();
						$pdf->SetFillColor(255, 255, 255);
					}					
					$m++;
					
					
					$max=88;
					$level1=$row['level1'];
					$len=strlen($level1);
					if($len == 0) $len=1;
					$brs=floor($len / $max) + 1;
					for ($i=0;$i<$brs;$i++){
						if($i!=0)$pls=1; else $pls=0;
						$lvl1=trim(substr($level1, ($i * $max), $max));	
						
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						if($i==0){
							$pdf->SetFont('Times','B','7');
							$pdf->Cell(44, 5, $row['number_id']."   ".$row['descr'], 0, 0, 'L', false);
							$pdf->SetFont('Times','','7');
						}else{
							$pdf->Cell(44, 5, "", 0, 0, 'L', false);
						}
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(94.3, 5, $lvl1, 0, 0, 'L', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						if($i==0){
							$pdf->Cell(16, 5, "1", 0, 0, 'C', false);
						}else{
							$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						}
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						if($i==0){
							$pdf->Cell(16, 5, $levels1[$n], 0, 0, 'C', false);
							$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
							$pdf->Cell(16, 5, $levels2[$n], 0, 0, 'C', false);
							$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						}else{
							$pdf->Cell(16, 5, "", 0, 0, 'C', false);
							$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
							$pdf->Cell(16, 5, "", 0, 0, 'C', false);
							$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);	
						}
						$pdf->Ln();		
					}
					$pdf->SetFillColor(205, 202, 255);
					$pdf->Cell($w, 0.1, "", 0, 0, 'L', true);
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					
					$max=88;
					$level2=$row['level2'];
					$len=strlen($level2);
					if($len == 0) $len=1;
					$brs=floor($len / $max) + 1;
					for ($i=0;$i<$brs;$i++){
						if($i!=0)$pls=1; else $pls=0;
						$lvl2=trim(substr($level2, ($i * $max), $max));	
						
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(44, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(94.3, 5, $lvl2, 0, 0, 'L', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						if($i==0){
							$pdf->Cell(16, 5, "2", 0, 0, 'C', false);
						}else{
							$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						}
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Ln();		
					}
					$pdf->SetFillColor(205, 202, 255);
					$pdf->Cell($w, 0.1, "", 0, 0, 'L', true);
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					
					$max=88;
					$level3=$row['level3'];
					$len=strlen($level3);
					if($len == 0) $len=1;
					$brs=floor($len / $max) + 1;
					for ($i=0;$i<$brs;$i++){
						if($i!=0)$pls=1; else $pls=0;
						$lvl3=trim(substr($level3, ($i * $max), $max));	
						
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(44, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(94.3, 5, $lvl3, 0, 0, 'L', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						if($i==0){
							$pdf->Cell(16, 5, "3", 0, 0, 'C', false);
						}else{
							$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						}
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Ln();		
					}
					$pdf->SetFillColor(205, 202, 255);
					$pdf->Cell($w, 0.1, "", 0, 0, 'L', true);
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					
					$max=88;
					$level4=$row['level4'];
					$len=strlen($level4);
					if($len == 0) $len=1;
					$brs=floor($len / $max) + 1;
					for ($i=0;$i<$brs;$i++){
						if($i!=0)$pls=1; else $pls=0;
						$lvl4=trim(substr($level4, ($i * $max), $max));	
						
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(44, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(94.3, 5, $lvl4, 0, 0, 'L', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						if($i==0){
							$pdf->Cell(16, 5, "4", 0, 0, 'C', false);
						}else{
							$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						}
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(16, 5, "", 0, 0, 'C', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Ln();		
					}
					$pdf->SetFillColor(205, 202, 255);
					$pdf->Cell($w, 0.1, "", 0, 0, 'L', true);
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					
					$max=125;
					$conclusion1=$conclusions1[$n];
					$len=strlen($conclusion1);
					if($len == 0) $len=1;
					$brs=floor($len / $max) + 1;
					for ($i=0;$i<$brs;$i++){
						if($i!=0)$pls=1; else $pls=0;
						$comment1=trim(substr($conclusion1, ($i * $max), $max));	
						
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(4, 5, "", 0, 0, 'C', false);
						if($i==0){
							$pdf->Cell(40, 5, "Employee Comment", 0, 0, 'L', false);
						}else{
							$pdf->Cell(40, 5, "", 0, 0, 'L', false);
						}
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(143.2, 5, $comment1, 0, 0, 'L', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Ln();		
					}
					$pdf->SetFillColor(205, 202, 255);
					$pdf->Cell($w, 0.1, "", 0, 0, 'L', true);
					$pdf->SetFillColor(255, 255, 255);
					$pdf->Ln();
					
					$max=125;
					$conclusion2=$conclusions2[$n];
					$len=strlen($conclusion2);
					if($len == 0) $len=1;
					$brs=floor($len / $max) + 1;
					for ($i=0;$i<$brs;$i++){
						if($i!=0)$pls=1; else $pls=0;
						$comment2=trim(substr($conclusion2, ($i * $max), $max));	
						
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(4, 5, "", 0, 0, 'C', false);
						if($i==0){
							$pdf->Cell(40, 5, "Superior Comment", 0, 0, 'L', false);
						}else{
							$pdf->Cell(40, 5, "", 0, 0, 'L', false);
						}
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Cell(143.2, 5, $comment2, 0, 0, 'L', false);
						$pdf->Cell(0.3, 5, "", 1, 0, 'L', true);
						$pdf->Ln();
					}
					$pdf->Cell($w, 0.1, "", 1, 0, 'L', true);
					$pdf->Ln();
					
					$n++;
				}
			}
			
			$pdf->AddPage();
			$pdf->SetFont('Times','B','12');
			if(!empty($temp)){$pdf->Image($temp,95,5,20,20);unlink($temp);$pdf->Cell(0, 18, "", 0, 1,'C');}
			$pdf->Cell(0, 5, $company, 0, 0,'C');
			$pdf->Ln();
			$pdf->SetFont('Times','B','11');
			$pdf->Cell(0, 5, "Performance Appraisal", 0, 0,'C');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','9');
			$query="select * from `tbaprparamcorea` order by `id` asc";
			$exe=sql_query($query);
			while($row=sql_fetch_array($exe)){
				$pdf->Cell(3, 5, "", 0, 0, 'C', false);
				$pdf->Cell(15, 5, "(".$row['low_value']." - ".$row['height_value'].")", 0, 0, 'L', false);
				$pdf->Cell(3, 5, ":", 0, 0, 'C', false);
				$pdf->Cell(150, 5, $row['descr'], 0, 0, 'L', false);
				$pdf->Ln();
			}
			$pdf->Ln();
			$pdf->SetFont('Times','B','9');
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(187.4, 7, "HEAD OF HR/ASSESSOR SHOULD ENSURE AND MAKE EFFORT TO OBTAIN USEFULL INPUT BY DIGGING", 0, 0, 'C', false);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(187.4, 7, "INFORMATION FROM A HANDFUL COLLEAGUES OF THE APPRAISED EMPLOYEE PRIOR TO MAKE", 0, 0, 'C', false);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Cell(187.4, 7, "FINAL SCORE.", 0, 0, 'C', false);
			$pdf->Cell(0.3, 7, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell($w, 0.3, "", 1, 0, 'L', true);
			$pdf->Ln();
			$pdf->Cell(0, 7, "", 0, 1, 'L', FALSE);
			$pdf->SetFont('Times','','7');
			$pdf->Cell(49, 5, "", 0, 0, 'C', false);
			$pdf->Cell(70, 5, "        ,                       ", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(49, 0.1, "", 0, 0, 'C', false);
			$pdf->Cell(70, 0.1, "____________________________________", 0, 0, 'C', false);
			$pdf->Cell(15, 0.1, "____________", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Cell(49, 5, "", 0, 0, 'C', false);
			$pdf->Cell(70, 5, "Dept Manager/Project Managers", 0, 0, 'C', false);
			$pdf->Cell(15, 5, "Date", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','B','7');
			$pdf->Cell(0, 5, "Acknowledge By,", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(22, 0.1, "", 0, 0, 'C', false);
			$pdf->Cell(40, 0.1, "_______________________________", 0, 0, 'C', false);
			$pdf->Cell(7, 0.1, "", 0, 0, 'C', false);
			$pdf->Cell(15, 0.1, "____________", 0, 0, 'C', false);
			$pdf->Cell(20, 0.1, "", 0, 0, 'C', false);
			$pdf->Cell(40, 0.1, "_______________________________", 0, 0, 'C', false);
			$pdf->Cell(7, 0.1, "", 0, 0, 'C', false);
			$pdf->Cell(15, 0.1, "____________", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Cell(22, 5, "", 0, 0, 'C', false);
			$pdf->Cell(40, 5, "Operation Department Manager", 0, 0, 'C', false);
			$pdf->Cell(7, 5, "", 0, 0, 'C', false);
			$pdf->Cell(15, 5, "Date", 0, 0, 'C', false);
			$pdf->Cell(20, 5, "", 0, 0, 'C', false);
			$pdf->Cell(40, 5, "GA & HRD Manager", 0, 0, 'C', false);
			$pdf->Cell(7, 5, "", 0, 0, 'C', false);
			$pdf->Cell(15, 5, "Date", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','B','7');
			$pdf->Cell(0, 5, "Approved By,", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Ln();
			$pdf->SetFont('Times','','7');
			$pdf->Cell(49, 0.1, "", 0, 0, 'C', false);
			$pdf->Cell(70, 0.1, "____________________________________", 0, 0, 'C', false);
			$pdf->Cell(15, 0.1, "____________", 0, 0, 'C', false);
			$pdf->Ln();
			$pdf->Cell(49, 5, "", 0, 0, 'C', false);
			$pdf->Cell(70, 5, "Director", 0, 0, 'C', false);
			$pdf->Cell(15, 5, "Date", 0, 0, 'C', false);
		}
		
		$pdf->Output();
		$pdf->Close();
	}else{
		echo "<strong>No Record's Found...</strong>";	
	}
?>